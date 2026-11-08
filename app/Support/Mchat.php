<?php

namespace App\Support;

use App\Enums\AnswerValue;
use App\Enums\FactKey;
use App\Enums\RiskLevel;
use App\Enums\RuleOperator;
use App\Enums\RuleStage;
use App\Enums\ScreeningOutcome;
use App\Models\InstrumentVersion;
use App\Models\RuleSet;

/**
 * Knowledge-base definitions taken from the supplied M-CHAT-R/F document
 * (Robins, Fein & Barton, 2009; Bahasa Melayu version, rev. 10 Aug 2018).
 */
final class Mchat
{
    /**
     * The number of items in the M-CHAT-R questionnaire.
     */
    public const ITEM_COUNT = 20;

    /**
     * Items for which a "YA" (yes) answer indicates ASD risk (document page 3).
     * For every other item a "TIDAK" (no) answer indicates risk.
     *
     * @var array<int, int>
     */
    public const YES_IS_RISK_ITEMS = [2, 5, 12];

    /**
     * The copyright notice that must accompany every reproduction (document page 2).
     */
    public const COPYRIGHT_NOTICE = '© 2009 Diana Robins, Deborah Fein, & Marianne Barton';

    /**
     * Identifies the item-scoring procedure implemented by MchatScorer, stored with every assessment.
     */
    public const SCORING_ALGORITHM_VERSION = 'M-CHAT-R item scoring (Robins, Fein & Barton 2009; Malay v2 p.3)';

    /**
     * Get the answer that indicates risk for the given item number.
     */
    public static function riskAnswerFor(int $itemNumber): AnswerValue
    {
        return in_array($itemNumber, self::YES_IS_RISK_ITEMS, true) ? AnswerValue::Yes : AnswerValue::No;
    }

    /**
     * Create the twenty items with placeholder wording.
     *
     * The official wording is copyrighted and its electronic reproduction requires the
     * rights holder's permission (document pages 2 and 6). An administrator enters the
     * verbatim text in a draft version once permission has been obtained.
     */
    public static function seedPlaceholderItems(InstrumentVersion $version): void
    {
        foreach (range(1, self::ITEM_COUNT) as $number) {
            $version->items()->create([
                'item_number' => $number,
                'question_text' => sprintf('[Item %d: enter the official M-CHAT-R (Bahasa Melayu) wording here once permission is confirmed]', $number),
                'example_text' => null,
                'risk_answer' => self::riskAnswerFor($number),
            ]);
        }
    }

    /**
     * Create the IF-THEN rules and recommendations of the official scoring algorithm (document page 3).
     */
    public static function seedOfficialRules(RuleSet $ruleSet): void
    {
        $recommendations = collect(self::recommendationDefinitions())
            ->mapWithKeys(fn (array $definition, string $code) => [
                $code => $ruleSet->recommendations()->create(['code' => $code, ...$definition]),
            ]);

        foreach (self::ruleDefinitions() as $definition) {
            $rule = $ruleSet->rules()->create([
                'code' => $definition['code'],
                'name' => $definition['name'],
                'stage' => $definition['stage'],
                'priority' => $definition['priority'],
                'concludes_risk_level' => $definition['risk_level'],
                'concludes_outcome' => $definition['outcome'],
                'recommendation_id' => $recommendations[$definition['recommendation']]->id,
                'explanation' => $definition['explanation'],
                'source_reference' => $definition['source'],
            ]);

            foreach ($definition['conditions'] as [$fact, $operator, $minimum, $maximum]) {
                $rule->conditions()->create([
                    'fact_key' => $fact,
                    'operator' => $operator,
                    'value_min' => $minimum,
                    'value_max' => $maximum,
                ]);
            }
        }
    }

    /**
     * The rules of the M-CHAT-R/F scoring algorithm.
     *
     * @return array<int, array{code: string, name: string, stage: RuleStage, priority: int, risk_level: RiskLevel, outcome: ScreeningOutcome, recommendation: string, explanation: string, source: string, conditions: array<int, array{0: FactKey, 1: RuleOperator, 2: int|null, 3: int|null}>}>
     */
    private static function ruleDefinitions(): array
    {
        $stageOne = 'M-CHAT-R/F (Malay v2), page 3: Algoritma Pemarkahan';
        $stageTwo = 'M-CHAT-R/F (Malay v2), page 3 (RISIKO-MEDIUM) and page 6: Arahan Penggunaan';

        return [
            [
                'stage' => RuleStage::Screening,
                'source' => $stageOne,
                'code' => 'R1-LOW-U24',
                'name' => 'Low risk, child younger than 24 months',
                'priority' => 10,
                'risk_level' => RiskLevel::Low,
                'outcome' => ScreeningOutcome::RescreenAfter24Months,
                'recommendation' => 'REC-LOW-RESCREEN',
                'explanation' => 'A total score of 0–2 is low risk. When the child is younger than 24 months the algorithm states the child should be screened again after 24 months of age.',
                'conditions' => [
                    [FactKey::TotalScore, RuleOperator::Between, 0, 2],
                    [FactKey::ChildAgeMonths, RuleOperator::LessThanOrEqual, null, 23],
                ],
            ],
            [
                'stage' => RuleStage::Screening,
                'source' => $stageOne,
                'code' => 'R2-LOW',
                'name' => 'Low risk, child aged 24 months or older',
                'priority' => 20,
                'risk_level' => RiskLevel::Low,
                'outcome' => ScreeningOutcome::NoFurtherAction,
                'recommendation' => 'REC-LOW',
                'explanation' => 'A total score of 0–2 is low risk. No further action is required unless surveillance indicates risk for ASD.',
                'conditions' => [
                    [FactKey::TotalScore, RuleOperator::Between, 0, 2],
                    [FactKey::ChildAgeMonths, RuleOperator::GreaterThanOrEqual, 24, null],
                ],
            ],
            [
                'stage' => RuleStage::Screening,
                'source' => $stageOne,
                'code' => 'R3-MEDIUM',
                'name' => 'Medium risk',
                'priority' => 30,
                'risk_level' => RiskLevel::Medium,
                'outcome' => ScreeningOutcome::FollowupRequired,
                'recommendation' => 'REC-MEDIUM',
                'explanation' => 'A total score of 3–7 is medium risk. The algorithm requires the M-CHAT-R/F Follow-Up interview for the at-risk responses.',
                'conditions' => [
                    [FactKey::TotalScore, RuleOperator::Between, 3, 7],
                ],
            ],
            [
                'stage' => RuleStage::Screening,
                'source' => $stageOne,
                'code' => 'R4-HIGH',
                'name' => 'High risk',
                'priority' => 40,
                'risk_level' => RiskLevel::High,
                'outcome' => ScreeningOutcome::Refer,
                'recommendation' => 'REC-HIGH',
                'explanation' => 'A total score of 8–20 is high risk. The Follow-Up may be bypassed and the child should be referred immediately for diagnostic evaluation and eligibility evaluation for early intervention.',
                'conditions' => [
                    [FactKey::TotalScore, RuleOperator::Between, 8, 20],
                ],
            ],
            [
                'stage' => RuleStage::Followup,
                'source' => $stageTwo,
                'code' => 'R5-FU-NEGATIVE',
                'name' => 'Follow-Up: screen negative',
                'priority' => 50,
                'risk_level' => RiskLevel::Medium,
                'outcome' => ScreeningOutcome::ScreenNegative,
                'recommendation' => 'REC-FU-NEGATIVE',
                'explanation' => 'When 0–1 items are still failed in the Follow-Up interview, the child has screened negative.',
                'conditions' => [
                    [FactKey::FollowupFailCount, RuleOperator::Between, 0, 1],
                ],
            ],
            [
                'stage' => RuleStage::Followup,
                'source' => $stageTwo,
                'code' => 'R6-FU-POSITIVE',
                'name' => 'Follow-Up: screen positive',
                'priority' => 60,
                'risk_level' => RiskLevel::Medium,
                'outcome' => ScreeningOutcome::ScreenPositive,
                'recommendation' => 'REC-FU-POSITIVE',
                'explanation' => 'When two or more items are still failed in the Follow-Up interview, the child has screened positive and should be referred for diagnostic evaluation and early-intervention eligibility.',
                'conditions' => [
                    [FactKey::FollowupFailCount, RuleOperator::GreaterThanOrEqual, 2, null],
                ],
            ],
        ];
    }

    /**
     * The recommendation content linked to each rule.
     *
     * @return array<string, array{title: string, explanation: string, recommendation_text: string}>
     */
    private static function recommendationDefinitions(): array
    {
        return [
            'REC-LOW-RESCREEN' => [
                'title' => 'Low risk: screen again after 24 months of age',
                'explanation' => 'The total score is within the M-CHAT-R low-risk range (0–2).',
                'recommendation_text' => 'Because your child is younger than 24 months, the M-CHAT-R scoring algorithm recommends screening again after your child turns 24 months. No other action is required unless ongoing developmental monitoring shows signs of risk.',
            ],
            'REC-LOW' => [
                'title' => 'Low risk',
                'explanation' => 'The total score is within the M-CHAT-R low-risk range (0–2).',
                'recommendation_text' => 'No further action is required by the M-CHAT-R scoring algorithm unless ongoing developmental monitoring shows signs of risk. Continue routine child health check-ups.',
            ],
            'REC-MEDIUM' => [
                'title' => 'Medium risk: follow-up interview required',
                'explanation' => 'The total score is within the M-CHAT-R medium-risk range (3–7).',
                'recommendation_text' => 'The M-CHAT-R/F requires a Follow-Up interview about the items your child did not pass. Cognitia does not conduct this interview. Please arrange the M-CHAT-R/F Follow-Up with a qualified healthcare professional, for example at a klinik kesihatan. Afterwards you can record the professional\'s PASS/FAIL results in Cognitia. If two or more items are still failed in the Follow-Up, your child screens positive and should be referred for diagnostic evaluation and early-intervention eligibility assessment.',
            ],
            'REC-FU-NEGATIVE' => [
                'title' => 'Screen negative after Follow-Up',
                'explanation' => 'Zero or one item was failed in the M-CHAT-R/F Follow-Up interview.',
                'recommendation_text' => 'Your child has screened negative. No further action is required unless developmental monitoring shows signs of risk for ASD. Your child should be screened again at future child health visits.',
            ],
            'REC-FU-POSITIVE' => [
                'title' => 'Screen positive: refer for evaluation',
                'explanation' => 'Two or more items were failed in the M-CHAT-R/F Follow-Up interview.',
                'recommendation_text' => 'The M-CHAT-R/F recommends referring your child for a diagnostic evaluation and an eligibility evaluation for early intervention as soon as possible. A positive screen does not mean your child has ASD: many children who screen positive are not diagnosed with ASD, but they are at higher risk of other developmental concerns and benefit from professional evaluation.',
            ],
            'REC-HIGH' => [
                'title' => 'High risk: refer for evaluation',
                'explanation' => 'The total score is within the M-CHAT-R high-risk range (8–20).',
                'recommendation_text' => 'The M-CHAT-R scoring algorithm recommends referring your child immediately for a diagnostic evaluation and an eligibility evaluation for early intervention. The Follow-Up interview is not required at this score. Please contact a qualified healthcare professional as soon as possible.',
            ],
        ];
    }
}
