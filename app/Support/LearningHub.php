<?php

namespace App\Support;

use Illuminate\Support\Carbon;

/**
 * The public Learning Hub: short, sourced explanations about autism, child development,
 * screening and what happens next, readable without an account.
 *
 * Every article is written in plain words from the trusted sources it lists, which were
 * checked on {@see self::CHECKED_ON}. Nothing here is a test, a checklist to score, or a
 * risk estimate. The M-CHAT-R questions themselves are never shown, and the screening text
 * repeats the wording already used elsewhere in Cognitia.
 *
 * @phpstan-type Block array{0: string, 1?: mixed, 2?: mixed}
 * @phpstan-type Article array{id: string, art?: string, title: string, summary: string, blocks: list<Block>, sources: list<string>, reviewer?: string|null}
 * @phpstan-type Tabs array{label: string, chip: string, ids: list<string>}
 * @phpstan-type Section array{slug: string, scene: string, title: string, short: string, summary: string, art: string, tint: string, ink: string, photo: array{0: string, 1: int, 2: int, 3: string}|null, articles: list<Article>, next: string, tabs?: Tabs}
 * @phpstan-type Source array{short: string, publisher: string, title: string, url: string, date: string|null, kind: string}
 */
final class LearningHub
{
    /**
     * The day the Cognitia team last checked every article against its sources.
     */
    public const CHECKED_ON = '2026-11-25';

    /**
     * The section slugs, in reading order.
     *
     * @return list<string>
     */
    public static function slugs(): array
    {
        return ['autism-101', 'child-development', 'what-have-you-noticed', 'understanding-screening', 'what-happens-next', 'family-learning'];
    }

    /**
     * One section by its slug.
     *
     * @return Section|null
     */
    public static function section(string $slug): ?array
    {
        return collect(self::sections())->firstWhere('slug', $slug);
    }

    /**
     * A link to one article, with its title, for the "What's on your mind?" chooser.
     *
     * @return array{title: string, url: string, art: string, tint: string}
     */
    public static function articleLink(string $slug, string $id): array
    {
        $section = self::section($slug);
        $article = collect($section['articles'] ?? [])->firstWhere('id', $id);

        return [
            'title' => $article['title'] ?? $section['title'] ?? '',
            'url' => route('learn.show', $slug).'#'.$id,
            'art' => $article['art'] ?? $section['art'] ?? 'book-open',
            'tint' => $section['tint'] ?? 'bg-surface-muted',
        ];
    }

    /**
     * Starting points by what is on the visitor's mind, each a short reading path.
     *
     * @return list<array{key: string, art: string, label: string, text: string, links: list<array{title: string, url: string, art: string, tint: string}>}>
     */
    public static function journeys(): array
    {
        return [
            ['key' => 'worried', 'art' => 'heart', 'label' => __('I\'m worried about my child'), 'text' => __('Start with when to talk to a doctor. You do not need to be certain first.'), 'links' => [
                self::articleLink('child-development', 'act-early'), self::articleLink('what-have-you-noticed', 'how-to-read'), self::articleLink('what-happens-next', 'the-path'),
            ]],
            ['key' => 'understand', 'art' => 'lightbulb', 'label' => __('I want to understand autism'), 'text' => __('The basics, why it is a spectrum, and what is not true.'), 'links' => [
                self::articleLink('autism-101', 'what-is-autism'), self::articleLink('autism-101', 'spectrum'), self::articleLink('autism-101', 'misconceptions'),
            ]],
            ['key' => 'growing', 'art' => 'sprout', 'label' => __('Is my child on track?'), 'text' => __('What most children can do at each age, and what to do if yours cannot yet.'), 'links' => [
                self::articleLink('child-development', 'milestones-by-age'), self::articleLink('child-development', 'act-early'), self::articleLink('child-development', 'tools'),
            ]],
            ['key' => 'screening', 'art' => 'clipboard-check', 'label' => __('I\'m thinking about screening'), 'text' => __('What screening is, who the M-CHAT-R/F is for, and what results mean.'), 'links' => [
                self::articleLink('understanding-screening', 'screening-or-diagnosis'), self::articleLink('understanding-screening', 'mchat'), self::articleLink('understanding-screening', 'results'),
            ]],
            ['key' => 'result', 'art' => 'map-pin', 'label' => __('We have a screening result'), 'text' => __('What the result means and the usual next steps in Malaysia.'), 'links' => [
                self::articleLink('understanding-screening', 'results'), self::articleLink('what-happens-next', 'the-path'), self::articleLink('what-happens-next', 'support-in-malaysia'),
            ]],
            ['key' => 'family', 'art' => 'users', 'label' => __('I\'m a grandparent, caregiver or teacher'), 'text' => __('How you can help, and how to share what you see.'), 'links' => [
                self::articleLink('family-learning', 'grandparents-caregivers'), self::articleLink('family-learning', 'educators'), self::articleLink('autism-101', 'misconceptions'),
            ]],
        ];
    }

    /**
     * A few sourced facts for the hub's front page.
     *
     * @return list<array{figure: string, text: string, source: string, url: string}>
     */
    public static function quickFacts(): array
    {
        return [
            ['figure' => '1 / 127', 'text' => __('WHO estimates that worldwide in 2021 about 1 in 127 people had autism.'), 'source' => 'WHO', 'url' => route('learn.show', 'autism-101').'#how-common'],
            ['figure' => __('18 months'), 'text' => __('Autism can sometimes be detected at 18 months or younger. By age 2, a diagnosis by an experienced professional can be considered reliable.'), 'source' => 'CDC', 'url' => route('learn.show', 'autism-101').'#misconceptions'],
            ['figure' => '75%', 'text' => __('Developmental milestones are things most children (75% or more) can do by a certain age.'), 'source' => 'CDC', 'url' => route('learn.show', 'child-development').'#what-are-milestones'],
            ['figure' => __('No blood test'), 'text' => __('There is no medical test like a blood test. Doctors look at the child\'s behaviour and development.'), 'source' => 'CDC', 'url' => route('learn.show', 'what-happens-next').'#assessment'],
        ];
    }

    /**
     * Words families often hear, explained in one line each, using the articles' own wording.
     *
     * @return list<array{term: string, meaning: string, url: string}>
     */
    public static function glossary(): array
    {
        return [
            ['term' => __('Autism (ASD)'), 'meaning' => __('Autism, also called autism spectrum disorder (ASD), is a diverse group of conditions related to the development of the brain.'), 'url' => route('learn.show', 'autism-101').'#what-is-autism'],
            ['term' => __('Spectrum'), 'meaning' => __('The abilities of autistic people can vary significantly. For example, some have advanced conversation skills, while others are nonverbal.'), 'url' => route('learn.show', 'autism-101').'#spectrum'],
            ['term' => __('Milestone'), 'meaning' => __('Developmental milestones are things most children (75% or more) can do by a certain age.'), 'url' => route('learn.show', 'child-development').'#what-are-milestones'],
            ['term' => __('Screening'), 'meaning' => __('A short, standard set of questions. It shows whether a child should be looked at more closely. It does not give a diagnosis.'), 'url' => route('learn.show', 'understanding-screening').'#screening-or-diagnosis'],
            ['term' => __('Diagnosis'), 'meaning' => __('A thorough assessment by an experienced professional, such as a developmental paediatrician, child psychologist or child psychiatrist.'), 'url' => route('learn.show', 'what-happens-next').'#assessment'],
            ['term' => 'M-CHAT-R/F', 'meaning' => __('A parent-report screening tool for toddlers aged 16 to 30 months.'), 'url' => route('learn.show', 'understanding-screening').'#mchat'],
            ['term' => __('Follow-Up interview'), 'meaning' => __('The second stage of the M-CHAT-R/F, with a trained professional.'), 'url' => route('learn.show', 'understanding-screening').'#follow-up'],
            ['term' => __('Echolalia'), 'meaning' => __('Repeats words or phrases over and over (called echolalia)'), 'url' => route('learn.show', 'what-have-you-noticed').'#communication'],
            ['term' => __('Early intervention'), 'meaning' => __('Support that starts early can make a real difference for the child and the family.'), 'url' => route('learn.show', 'what-happens-next').'#early-intervention'],
            ['term' => 'OKU', 'meaning' => __('Registering as a person with disabilities (OKU) helps plan services such as early intervention and education. Autism is listed under learning disabilities. Register at any district welfare office (Pejabat Kebajikan Masyarakat Daerah) or online.'), 'url' => route('learn.show', 'what-happens-next').'#support-in-malaysia'],
        ];
    }

    /**
     * The trusted sources the articles are written from. The date is the one printed on the
     * source page itself, and the kind says what that date means.
     *
     * @return array<string, Source>
     */
    public static function sources(): array
    {
        return [
            'who-autism' => ['short' => 'WHO', 'publisher' => __('World Health Organization (WHO)'), 'title' => __('Autism: fact sheet'), 'url' => 'https://www.who.int/news-room/fact-sheets/detail/autism-spectrum-disorders', 'date' => '2025-09-17', 'kind' => 'published'],
            'cdc-about' => ['short' => 'CDC', 'publisher' => __('US Centers for Disease Control and Prevention (CDC)'), 'title' => __('About Autism Spectrum Disorder'), 'url' => 'https://www.cdc.gov/autism/about/index.html', 'date' => '2026-04-13', 'kind' => 'dated'],
            'cdc-signs' => ['short' => 'CDC', 'publisher' => __('US Centers for Disease Control and Prevention (CDC)'), 'title' => __('Signs and Symptoms of Autism Spectrum Disorder'), 'url' => 'https://www.cdc.gov/autism/signs-symptoms/index.html', 'date' => '2024-05-16', 'kind' => 'dated'],
            'cdc-screening' => ['short' => 'CDC', 'publisher' => __('US Centers for Disease Control and Prevention (CDC)'), 'title' => __('Clinical Screening for Autism Spectrum Disorder'), 'url' => 'https://www.cdc.gov/autism/hcp/diagnosis/screening.html', 'date' => '2026-10-02', 'kind' => 'reviewed'],
            'cdc-milestones' => ['short' => 'CDC', 'publisher' => __('CDC: Learn the Signs. Act Early.'), 'title' => __('Milestones by age'), 'url' => 'https://www.cdc.gov/act-early/milestones/index.html', 'date' => '2026-05-16', 'kind' => 'reviewed'],
            'cdc-tracker' => ['short' => 'CDC', 'publisher' => __('CDC: Learn the Signs. Act Early.'), 'title' => __('Milestone Tracker app'), 'url' => 'https://www.cdc.gov/act-early/milestones-app/index.html', 'date' => null, 'kind' => 'none'],
            'mchat' => ['short' => 'M-CHAT-R/F', 'publisher' => __('Diana L. Robins, Deborah Fein and Marianne Barton'), 'title' => __('M-CHAT-R/F and its scoring algorithm (© 2009; Bahasa Melayu version, rev. 10 Aug 2018)'), 'url' => 'https://mchatscreen.com', 'date' => null, 'kind' => 'none'],
            'aq-child-malay' => ['short' => 'MJMS', 'publisher' => __('Hashmi, Ah Gang, Sombuling, Md Nawi and Megat Ahmad, Universiti Malaysia Sabah'), 'title' => __('Psychometric properties and factor structure of the Malay autism spectrum quotient: children\'s version (Malaysian Journal of Medical Sciences, 2021)'), 'url' => 'https://doi.org/10.21315/mjms2021.28.6.11', 'date' => '2021-12-22', 'kind' => 'published'],
            'nasom' => ['short' => 'NASOM', 'publisher' => __('National Autism Society of Malaysia (NASOM)'), 'title' => __('Programmes and Learn the Signs'), 'url' => 'https://www.nasom.org.my/learn-the-signs/', 'date' => null, 'kind' => 'none'],
            'jkm-oku' => ['short' => 'JKM', 'publisher' => __('Jabatan Kebajikan Masyarakat (JKM)'), 'title' => __('Pendaftaran Orang Kurang Upaya (OKU)'), 'url' => 'https://www.jkm.gov.my/main/article/pendaftaran-orang-kurang-upaya-oku', 'date' => '2021-05-03', 'kind' => 'updated'],
            'jkm-pdk' => ['short' => 'JKM', 'publisher' => __('Jabatan Kebajikan Masyarakat (JKM)'), 'title' => __('Program Pemulihan Dalam Komuniti (PDK)'), 'url' => 'https://www.jkm.gov.my/main/article/program-pemulihan-dalam-komuniti-pdk', 'date' => '2025-05-20', 'kind' => 'updated'],
            'cognitia' => ['short' => 'Cognitia', 'publisher' => 'Cognitia', 'title' => __('How Cognitia works (this website)'), 'url' => '', 'date' => self::CHECKED_ON, 'kind' => 'updated'],
        ];
    }

    /**
     * The words that describe a source's date, such as "Reviewed 2 Oct 2026".
     *
     * @param  Source  $source
     */
    public static function sourceDate(array $source): string
    {
        if ($source['date'] === null) {
            return __('No date shown on the source');
        }

        $date = Carbon::parse($source['date'])->translatedFormat('j M Y');

        return match ($source['kind']) {
            'published' => __('Published :date', ['date' => $date]),
            'reviewed' => __('Reviewed :date', ['date' => $date]),
            'updated' => __('Updated :date', ['date' => $date]),
            default => __('Page dated :date', ['date' => $date]),
        };
    }

    /**
     * Every article as plain text, for the search box on the hub pages.
     *
     * @return list<array{section: string, title: string, summary: string, text: string, url: string}>
     */
    public static function searchIndex(): array
    {
        $entries = [];

        foreach (self::sections() as $section) {
            foreach ($section['articles'] as $article) {
                $entries[] = [
                    'section' => $section['title'],
                    'title' => $article['title'],
                    'summary' => $article['summary'],
                    'text' => mb_strtolower(implode(' ', array_merge([$section['title'], $article['title'], $article['summary']], self::blockText($article['blocks'])))),
                    'url' => route('learn.show', $section['slug']).'#'.$article['id'],
                ];
            }
        }

        return $entries;
    }

    /**
     * The searchable words inside a list of blocks.
     *
     * @param  list<Block>  $blocks
     * @return list<string>
     */
    private static function blockText(array $blocks): array
    {
        $words = [];

        array_walk_recursive($blocks, function (mixed $value) use (&$words): void {
            if (is_string($value) && str_contains($value, ' ')) {
                $words[] = $value;
            }
        });

        return $words;
    }

    /**
     * CDC milestones by age, lightly reworded ("your child", "they"). Most children (75% or
     * more) can do these by the age shown. They are not a screening tool.
     *
     * @return list<array{age: string, areas: array<string, list<string>>, url: string}>
     */
    public static function milestones(): array
    {
        $social = __('Social and emotional');
        $language = __('Language and communication');
        $thinking = __('Learning and thinking');
        $movement = __('Movement and physical');
        $page = 'https://www.cdc.gov/act-early/milestones/';

        return [
            ['age' => __('9 months'), 'url' => $page.'9-months.html', 'areas' => [
                $social => [__('Is shy, clingy or fearful around strangers'), __('Shows several facial expressions, like happy, sad, angry and surprised'), __('Looks when you call their name'), __('Reacts when you leave (looks, reaches for you or cries)'), __('Smiles or laughs when you play peek-a-boo')],
                $language => [__('Makes a lot of different sounds like "mamamama" and "bababababa"'), __('Lifts arms up to be picked up')],
                $thinking => [__('Looks for objects when dropped out of sight, like a spoon or toy'), __('Bangs two things together')],
                $movement => [__('Gets to a sitting position by themself'), __('Moves things from one hand to the other'), __('Uses fingers to "rake" food towards themself'), __('Sits without support')],
            ]],
            ['age' => __('1 year'), 'url' => $page.'1-year.html', 'areas' => [
                $social => [__('Plays games with you, like pat-a-cake')],
                $language => [__('Waves "bye-bye"'), __('Calls a parent "mama" or "dada" or another special name'), __('Understands "no" (pauses briefly or stops when you say it)')],
                $thinking => [__('Puts something in a container, like a block in a cup'), __('Looks for things they see you hide, like a toy under a blanket')],
                $movement => [__('Pulls up to stand'), __('Walks, holding on to furniture'), __('Drinks from a cup without a lid, as you hold it'), __('Picks things up between thumb and pointer finger, like small bits of food')],
            ]],
            ['age' => __('15 months'), 'url' => $page.'15-months.html', 'areas' => [
                $social => [__('Copies other children while playing, like taking toys out of a container when another child does'), __('Shows you an object they like'), __('Claps when excited'), __('Hugs a stuffed doll or other toy'), __('Shows you affection (hugs, cuddles or kisses you)')],
                $language => [__('Tries to say one or two words besides "mama" or "dada", like "ba" for ball'), __('Looks at a familiar object when you name it'), __('Follows directions given with both a gesture and words, like giving you a toy when you hold out your hand and ask for it'), __('Points to ask for something or to get help')],
                $thinking => [__('Tries to use things the right way, like a phone, cup or book'), __('Stacks at least two small objects, like blocks')],
                $movement => [__('Takes a few steps on their own'), __('Uses fingers to feed themself some food')],
            ]],
            ['age' => __('18 months'), 'url' => $page.'18-months.html', 'areas' => [
                $social => [__('Moves away from you, but looks to make sure you are close by'), __('Points to show you something interesting'), __('Puts hands out for you to wash them'), __('Looks at a few pages in a book with you'), __('Helps you dress them by pushing an arm through a sleeve or lifting up a foot')],
                $language => [__('Tries to say three or more words besides "mama" or "dada"'), __('Follows one-step directions without any gestures, like giving you the toy when you say "Give it to me"')],
                $thinking => [__('Copies you doing chores, like sweeping with a broom'), __('Plays with toys in a simple way, like pushing a toy car')],
                $movement => [__('Walks without holding on to anyone or anything'), __('Scribbles'), __('Drinks from a cup without a lid and may spill sometimes'), __('Feeds themself with their fingers'), __('Tries to use a spoon'), __('Climbs on and off a couch or chair without help')],
            ]],
            ['age' => __('2 years'), 'url' => $page.'2-years.html', 'areas' => [
                $social => [__('Notices when others are hurt or upset, like pausing or looking sad when someone is crying'), __('Looks at your face to see how to react in a new situation')],
                $language => [__('Points to things in a book when you ask, like "Where is the bear?"'), __('Says at least two words together, like "More milk"'), __('Points to at least two body parts when you ask them to show you'), __('Uses more gestures than just waving and pointing, like blowing a kiss or nodding yes')],
                $thinking => [__('Holds something in one hand while using the other hand, like holding a container and taking the lid off'), __('Tries to use switches, knobs or buttons on a toy'), __('Plays with more than one toy at the same time, like putting toy food on a toy plate')],
                $movement => [__('Kicks a ball'), __('Runs'), __('Walks (not climbs) up a few stairs with or without help'), __('Eats with a spoon')],
            ]],
            ['age' => __('30 months'), 'url' => $page.'30-months.html', 'areas' => [
                $social => [__('Plays next to other children and sometimes plays with them'), __('Shows you what they can do by saying "Look at me!"'), __('Follows simple routines when told, like helping to pick up toys at clean-up time')],
                $language => [__('Says about 50 words'), __('Says two or more words together, with one action word, like "Doggie run"'), __('Names things in a book when you point and ask "What is this?"'), __('Says words like "I", "me" or "we"')],
                $thinking => [__('Uses things to pretend, like feeding a block to a doll as if it were food'), __('Shows simple problem-solving skills, like standing on a small stool to reach something'), __('Follows two-step instructions like "Put the toy down and close the door"'), __('Shows they know at least one colour, like pointing to a red crayon when you ask')],
                $movement => [__('Uses hands to twist things, like turning doorknobs or unscrewing lids'), __('Takes some clothes off by themself, like loose trousers or an open jacket'), __('Jumps off the ground with both feet'), __('Turns book pages, one at a time, when you read together')],
            ]],
            ['age' => __('3 years'), 'url' => $page.'3-years.html', 'areas' => [
                $social => [__('Calms down within 10 minutes after you leave, like at a childcare drop-off'), __('Notices other children and joins them to play')],
                $language => [__('Talks with you in conversation using at least two back-and-forth exchanges'), __('Asks "who", "what", "where" or "why" questions'), __('Says what action is happening in a picture or book when asked, like "running" or "eating"'), __('Says their first name when asked'), __('Talks well enough for others to understand, most of the time')],
                $thinking => [__('Draws a circle when you show them how'), __('Avoids touching hot objects, like a stove, when you warn them')],
                $movement => [__('Strings items together, like large beads or macaroni'), __('Puts on some clothes by themself, like loose trousers or a jacket'), __('Uses a fork')],
            ]],
            ['age' => __('4 years'), 'url' => $page.'4-years.html', 'areas' => [
                $social => [__('Pretends to be something else during play, like a teacher, superhero or dog'), __('Asks to go and play with children if none are around'), __('Comforts others who are hurt or sad, like hugging a crying friend'), __('Avoids danger, like not jumping from tall heights at the playground'), __('Likes to be a "helper"'), __('Changes behaviour based on where they are, like a place of worship, a library or a playground')],
                $language => [__('Says sentences with four or more words'), __('Says some words from a song, story or nursery rhyme'), __('Talks about at least one thing that happened during their day'), __('Answers simple questions like "What is a coat for?"')],
                $thinking => [__('Names a few colours of items'), __('Tells what comes next in a well-known story'), __('Draws a person with three or more body parts')],
                $movement => [__('Catches a large ball most of the time'), __('Serves themself food or pours water, with an adult watching'), __('Unbuttons some buttons'), __('Holds a crayon or pencil between fingers and thumb (not a fist)')],
            ]],
        ];
    }

    /**
     * The six sections and their articles.
     *
     * @return list<Section>
     */
    public static function sections(): array
    {
        return [
            [
                'slug' => 'autism-101',
                'scene' => 'friends-together',
                'title' => __('Autism 101'),
                'short' => __('Autism 101'),
                'summary' => __('What autism is, why it is called a spectrum, and common misconceptions.'),
                'art' => 'lightbulb',
                'tint' => 'bg-home-soft',
                'ink' => 'text-home-ink',
                'photo' => ['bike.jpg', 900, 1349, __('A mother gently pushing her toddler along on a small bike')],
                'next' => 'child-development',
                'articles' => [
                    ['id' => 'what-is-autism', 'title' => __('What is autism?'), 'summary' => __('A difference in how the brain develops, which affects how a person communicates, interacts and learns.'), 'sources' => ['who-autism', 'cdc-about'], 'blocks' => [
                        ['text', __('Autism, also called autism spectrum disorder (ASD), is a diverse group of conditions related to the development of the brain.')],
                        ['text', __('Autistic people may behave, communicate, interact and learn in ways that are different from most other people.')],
                        ['text', __('There is no medical test, like a blood test, for autism. Doctors look at a child\'s behaviour and development to make a diagnosis.')],
                    ]],
                    ['id' => 'characteristics', 'title' => __('Common characteristics'), 'summary' => __('Differences in social interaction and communication, and in patterns of activity and behaviour.'), 'sources' => ['who-autism', 'cdc-signs'], 'blocks' => [
                        ['text', __('WHO describes two groups of characteristics:')],
                        ['infographic', 'characteristics'],
                        ['callout', __('Autistic children may not show all, or any, of the examples you read about. Seeing one of them does not mean a child is autistic.')],
                        ['link', __('See everyday examples in What have you noticed?'), 'what-have-you-noticed'],
                    ]],
                    ['id' => 'spectrum', 'title' => __('Why it is called a spectrum'), 'summary' => __('Abilities and needs vary greatly from one autistic person to another.'), 'sources' => ['who-autism', 'cdc-about'], 'blocks' => [
                        ['text', __('The abilities of autistic people can vary significantly. For example, some have advanced conversation skills, while others are nonverbal.')],
                        ['infographic', 'spectrum'],
                        ['text', __('This is why autism is described as a diverse group of conditions, and why each child\'s needs and support look different.')],
                    ]],
                    ['id' => 'how-common', 'title' => __('How common is autism?'), 'summary' => __('About 1 in 127 people worldwide, according to WHO\'s estimate for 2021.'), 'sources' => ['who-autism'], 'blocks' => [
                        ['stat', '1 / 127', __('WHO estimates that worldwide in 2021 about 1 in 127 people had autism.')],
                        ['text', __('This is an average. Reported numbers vary a lot between studies, and in many low- and middle-income countries the number is not known.')],
                        ['text', __('Characteristics of autism may be noticed in early childhood, but autism is often not diagnosed until much later.')],
                    ]],
                    ['id' => 'causes', 'title' => __('What causes autism?'), 'summary' => __('There is no single cause. Many genetic and environmental factors are probably involved.'), 'sources' => ['who-autism'], 'blocks' => [
                        ['text', __('WHO explains that there are probably many factors that make a child more likely to be autistic, including environmental and genetic factors.')],
                    ]],
                    ['id' => 'misconceptions', 'title' => __('Common misconceptions'), 'summary' => __('Six things people often believe about autism, and what the evidence says.'), 'sources' => ['who-autism', 'cdc-about', 'cdc-screening', 'nasom'], 'blocks' => [
                        ['myths', [
                            [__('Vaccines cause autism.'), __('WHO states that extensive research shows the measles, mumps and rubella (MMR) vaccine does not cause autism. The study that suggested a link was later proven wrong and fraudulent, and other childhood vaccines do not increase the risk of autism.'), 'who-autism'],
                            [__('A blood test can show whether a child is autistic.'), __('There is no medical test like a blood test. Doctors look at the child\'s behaviour and development.'), 'cdc-about'],
                            [__('One unusual behaviour means a child is autistic.'), __('No single behaviour shows autism. Professionals look for a pattern across communication, social interaction, behaviour and senses.'), 'nasom'],
                            [__('You have to wait until school age to find out.'), __('Autism can sometimes be detected at 18 months or younger. By age 2, a diagnosis by an experienced professional can be considered reliable.'), 'cdc-about'],
                            [__('A screening result is a diagnosis.'), __('Screening tools do not result in diagnoses. A positive screening result should be followed by a thorough assessment.'), 'cdc-screening'],
                            [__('Nothing can be done to help.'), __('Timely access to early, evidence-based psychosocial interventions can improve how autistic children communicate and interact socially.'), 'who-autism'],
                        ]],
                    ]],
                ],
            ],
            [
                'slug' => 'child-development',
                'scene' => 'toddler-blocks',
                'title' => __('Understanding child development'),
                'short' => __('Development'),
                'summary' => __('Milestones by age, from 9 months to 4 years, and when to talk to a doctor.'),
                'art' => 'sprout',
                'tint' => 'bg-signal-soft',
                'ink' => 'text-success-ink',
                'photo' => ['mother-baby.jpg', 900, 600, __('A mother holding her baby close outdoors, among yellow autumn trees')],
                'next' => 'what-have-you-noticed',
                'articles' => [
                    ['id' => 'what-are-milestones', 'title' => __('What are developmental milestones?'), 'summary' => __('Things most children can do by a certain age, in four areas of development.'), 'sources' => ['cdc-milestones'], 'blocks' => [
                        ['text', __('Developmental milestones are things most children (75% or more) can do by a certain age. They are grouped into four areas:')],
                        ['areas'],
                        ['callout', __('Milestones are for learning and for talking with your child\'s doctor. They are not a test and are not a substitute for developmental screening with a validated tool.')],
                    ]],
                    ['id' => 'milestones-by-age', 'title' => __('Milestones by age'), 'summary' => __('Choose an age to see what most children can do by then.'), 'sources' => ['cdc-milestones'], 'blocks' => [
                        ['milestones'],
                    ]],
                    ['id' => 'act-early', 'title' => __('When to talk to a doctor'), 'summary' => __('You know your child best. If you are worried, do not wait.'), 'sources' => ['cdc-milestones'], 'blocks' => [
                        ['text', __('Talk with your child\'s doctor, share your concerns and ask about developmental screening if your child:')],
                        ['list', [
                            __('is not meeting one or more milestones for their age,'),
                            __('has lost skills they once had, or'),
                            __('worries you in any other way.'),
                        ]],
                        ['text', __('If you or the doctor are still concerned, ask for a referral to a specialist who can assess your child further, and ask about early intervention services.')],
                        ['callout', __('In Malaysia, you can start with the doctor at your Klinik Kesihatan or your family doctor.')],
                    ]],
                    ['id' => 'tools', 'title' => __('Photos, videos and a milestone app'), 'summary' => __('CDC shows each milestone with a photo or video, and offers a free app.'), 'sources' => ['cdc-milestones', 'cdc-tracker'], 'blocks' => [
                        ['resources', [
                            [__('Milestone photos and videos'), __('Short clips and photos that show what each milestone looks like. In English.'), 'https://www.cdc.gov/act-early/milestones/index.html', 'play-circle'],
                            [__('Milestone Tracker app'), __('A free CDC app for iOS and Android to keep track of milestones and share them with the doctor. In English.'), 'https://www.cdc.gov/act-early/milestones-app/index.html', 'device-phone-mobile'],
                        ]],
                        ['text', __('These open on the CDC website. Cognitia does not embed videos, so nothing about your visit is sent to a video service.')],
                    ]],
                ],
            ],
            [
                'slug' => 'what-have-you-noticed',
                'scene' => 'playing-together',
                'title' => __('What have you noticed?'),
                'short' => __('Noticed something?'),
                'summary' => __('Everyday examples of differences in communication, social interaction, play, behaviour and the senses.'),
                'art' => 'search',
                'tint' => 'bg-obs-soft',
                'ink' => 'text-obs-ink',
                'photo' => ['blocks.jpg', 900, 600, __('A teacher showing colourful blocks to young children')],
                'next' => 'understanding-screening',
                'tabs' => ['label' => __('Choose an area'), 'chip' => __('Explore by area'), 'ids' => ['communication', 'social-interaction', 'play', 'behaviour', 'sensory', 'other']],
                'articles' => [
                    ['id' => 'how-to-read', 'title' => __('How to read these examples'), 'summary' => __('They help you describe what you see. They are not a checklist and nothing is scored.'), 'sources' => ['cdc-signs', 'nasom'], 'blocks' => [
                        ['text', __('The examples on this page come from CDC\'s list of signs of autism. Many children show some of them for other reasons, and autistic children may not show all, or any, of them.')],
                        ['text', __('No single behaviour shows autism. What matters is a pattern over time and across places, which a professional can look at with you.')],
                        ['callout', __('If something here sounds like your child, or if your child has lost skills they once had, talk to your child\'s doctor. You do not need to wait for a screening.')],
                    ]],
                    ['id' => 'communication', 'art' => 'message-circle-more', 'title' => __('Communication'), 'summary' => __('How a child uses sounds, words and gestures to connect with you.'), 'sources' => ['cdc-signs'], 'blocks' => [
                        ['signs', [
                            [__('By 9 months'), __('Does not respond to their name')],
                            [__('By 12 months'), __('Uses few or no gestures, for example does not wave goodbye')],
                            [__('By 18 months'), __('Does not point to show you something interesting')],
                            [null, __('Repeats words or phrases over and over (called echolalia)')],
                            [null, __('Language skills develop later than expected')],
                        ]],
                    ]],
                    ['id' => 'social-interaction', 'art' => 'users', 'title' => __('Social interaction'), 'summary' => __('How a child shares attention, feelings and interest with other people.'), 'sources' => ['cdc-signs'], 'blocks' => [
                        ['signs', [
                            [null, __('Avoids or does not keep eye contact')],
                            [__('By 9 months'), __('Does not show facial expressions such as happy, sad, angry and surprised')],
                            [__('By 15 months'), __('Does not share interests with others, for example by showing you an object they like')],
                            [__('By 2 years'), __('Does not notice when others are hurt or upset')],
                            [__('By 3 years'), __('Does not notice other children and join them in play')],
                        ]],
                    ]],
                    ['id' => 'play', 'art' => 'blocks', 'title' => __('Play'), 'summary' => __('How a child plays with toys, games and pretend.'), 'sources' => ['cdc-signs'], 'blocks' => [
                        ['signs', [
                            [__('By 12 months'), __('Does not play simple interactive games like pat-a-cake')],
                            [null, __('Plays with toys the same way every time')],
                            [null, __('Lines up toys or other objects and gets upset when the order is changed')],
                            [null, __('Is focused on parts of objects, for example wheels')],
                            [__('By 4 years'), __('Does not pretend to be something else, like a teacher or superhero, during play')],
                            [__('By 5 years'), __('Does not sing, dance or act for you')],
                        ]],
                    ]],
                    ['id' => 'behaviour', 'art' => 'calendar-clock', 'title' => __('Behaviour and routines'), 'summary' => __('How a child copes with change and the patterns in what they do.'), 'sources' => ['cdc-signs', 'who-autism'], 'blocks' => [
                        ['signs', [
                            [null, __('Gets upset by minor changes, or finds it hard to move from one activity to another')],
                            [null, __('Must follow certain routines')],
                            [null, __('Has very strong, focused interests')],
                            [null, __('Flaps hands, rocks body or spins in circles')],
                        ]],
                    ]],
                    ['id' => 'sensory', 'art' => 'sparkles', 'title' => __('Senses'), 'summary' => __('How a child reacts to sounds, smells, tastes, sights and touch.'), 'sources' => ['cdc-signs', 'who-autism'], 'blocks' => [
                        ['signs', [
                            [null, __('Has unusual reactions to the way things sound, smell, taste, look or feel')],
                            [null, __('Has unusual eating or sleeping habits')],
                        ]],
                    ]],
                    ['id' => 'other', 'art' => 'clipboard-check', 'title' => __('Other things a doctor may ask about'), 'summary' => __('Many autistic children also have other related characteristics.'), 'sources' => ['cdc-signs'], 'blocks' => [
                        ['list', [
                            __('Movement, learning or language skills developing later than expected'),
                            __('Being very active, impulsive or finding it hard to pay attention'),
                            __('Seizures (epilepsy)'),
                            __('Tummy problems, for example constipation'),
                            __('Unusual mood or emotional reactions, anxiety or a lot of worry'),
                            __('Less fear, or more fear, than expected'),
                        ]],
                    ]],
                ],
            ],
            [
                'slug' => 'understanding-screening',
                'scene' => 'writing-notes',
                'title' => __('Understanding screening'),
                'short' => __('Screening'),
                'summary' => __('What screening is, the M-CHAT-R/F and the AQ-Child, who they are for, and what the results mean.'),
                'art' => 'clipboard-check',
                'tint' => 'bg-screen-soft',
                'ink' => 'text-screen-ink',
                'photo' => null,
                'next' => 'what-happens-next',
                'articles' => [
                    ['id' => 'screening-or-diagnosis', 'title' => __('Screening is not diagnosis'), 'summary' => __('Screening finds children who may need a closer look. Only a professional can diagnose.'), 'sources' => ['cdc-screening', 'cdc-about'], 'blocks' => [
                        ['compare', [
                            [__('Screening'), __('A short, standard set of questions. It shows whether a child should be looked at more closely. It does not give a diagnosis.'), 'clipboard-document-check', 'screening'],
                            [__('Diagnosis'), __('A thorough assessment by an experienced professional, such as a developmental paediatrician, child psychologist or child psychiatrist.'), 'user-group', 'observation'],
                        ]],
                        ['text', __('A positive screening result should be followed by a thorough assessment.')],
                    ]],
                    ['id' => 'when', 'title' => __('When children are screened'), 'summary' => __('The American Academy of Pediatrics recommends autism screening at 18 and 24 months, or whenever there is a concern.'), 'sources' => ['cdc-screening', 'cdc-milestones'], 'blocks' => [
                        ['text', __('As reported by CDC, the American Academy of Pediatrics (AAP) recommends:')],
                        ['list', [
                            __('screening for general development at 9, 18 and 30 months, and'),
                            __('screening for autism at 18 and 24 months, or whenever a parent or doctor has a concern.'),
                        ]],
                        ['callout', __('These are US recommendations. Ask your Klinik Kesihatan or family doctor about the checks for your child in Malaysia.')],
                    ]],
                    ['id' => 'mchat', 'title' => __('The M-CHAT-R/F'), 'summary' => __('A parent-report screening tool for toddlers aged 16 to 30 months.'), 'sources' => ['mchat'], 'blocks' => [
                        ['text', __('Cognitia uses the Modified Checklist for Autism in Toddlers, Revised, with Follow-Up (M-CHAT-R/F), developed by Diana L. Robins, Deborah Fein and Marianne Barton (© 2009). It is a parent-report screening tool for children aged 16 to 30 months, with 20 Yes/No questions about the child\'s usual behaviour.')],
                        ['text', __('The M-CHAT-R is validated only for children aged 16 to 30 months. Outside that age Cognitia does not produce a screening result, but you can still record observations and speak to a healthcare professional.')],
                        ['text', __('Cognitia offers the official M-CHAT-R in Bahasa Melayu and in English. Both have the same 20 questions in the same order and are scored the same way. You choose the language before you start, and it stays the same until you submit.')],
                    ]],
                    ['id' => 'aq-child', 'title' => __('The Malay AQ-Child'), 'summary' => __('A separate parent questionnaire, studied in Malaysia with children aged 6 to 12 years.'), 'sources' => ['aq-child-malay'], 'blocks' => [
                        ['text', __('The Autism Spectrum Quotient: Children\'s Version (AQ-Child) is a separate parent-report questionnaire. Its Malay version was studied by researchers at Universiti Malaysia Sabah with the parents of 700 children aged 6 to 12 years in Kota Kinabalu. The validated Malay version has 41 statements, and for each one the parent chooses how much they agree.')],
                        ['compare', [
                            ['M-CHAT-R/F', __('For toddlers aged 16 to 30 months. 20 Yes/No questions, with a Follow-Up interview for some results.'), 'clipboard-document-check', 'screening'],
                            ['AQ-Child', __('For children aged 6 to 12 years. 41 statements, each answered on a four-point agreement scale.'), 'book-open', 'observation'],
                        ]],
                        ['text', __('The two questionnaires are for different ages and are scored separately. Cognitia never combines their results.')],
                        ['callout', __('The researchers note that the AQ-Child can be useful for screening but cannot replace a clinical diagnosis. If you are worried about your child, talk to a doctor whatever the result.')],
                    ]],
                    ['id' => 'questionnaire', 'title' => __('What the questionnaires are like'), 'summary' => __('The M-CHAT-R has 20 Yes/No questions; the AQ-Child has 41 statements with four answer choices.'), 'sources' => ['mchat', 'aq-child-malay', 'cognitia'], 'blocks' => [
                        ['compare', [
                            ['M-CHAT-R', __('20 Yes/No questions about how your toddler usually behaves, in Bahasa Melayu or English. It takes about 5 minutes.'), 'clipboard-document-check', 'screening'],
                            ['AQ-Child', __('41 statements about your child, in Bahasa Melayu. For each one you choose Sangat Setuju, Setuju, Tidak Setuju or Sangat Tidak Setuju.'), 'book-open', 'observation'],
                        ]],
                        ['text', __('For both, your answers are saved as you go, so you can stop and continue later. Answer about what your child usually does.')],
                        ['text', __('The questions are shown only inside a parent account, because the answers belong to your child\'s private record.')],
                    ]],
                    ['id' => 'results', 'title' => __('How the scores are interpreted'), 'summary' => __('The M-CHAT-R gives a low, medium or high result; the AQ-Child total is compared with a cut-off.'), 'sources' => ['mchat', 'aq-child-malay'], 'blocks' => [
                        ['scores'],
                        ['text', __('AQ-Child: each answer scores 0 to 3, and the total runs from 0 to 123. The study that validated the Malay version reported 63 as the cut-off.')],
                        ['infographic', 'aq-scale'],
                        ['callout', __('A result below the cut-off or in the low band does not rule out autism. If you are still worried about your child, talk to a doctor now. Do not wait for the next screening.')],
                    ]],
                    ['id' => 'follow-up', 'title' => __('The Follow-Up interview'), 'summary' => __('The second stage of the M-CHAT-R/F, with a trained professional.'), 'sources' => ['mchat'], 'blocks' => [
                        ['infographic', 'mchat-flow'],
                        ['text', __('The second stage of the M-CHAT-R/F is a structured interview conducted by a trained interviewer. Cognitia does not conduct it. For a medium-risk result, Cognitia recommends arranging the Follow-Up with a qualified healthcare professional.')],
                    ]],
                    ['id' => 'how-cognitia-works', 'title' => __('How Cognitia produces a result'), 'summary' => __('Published rules, not artificial intelligence. Observations are never added to the score.'), 'sources' => ['mchat', 'aq-child-malay', 'cognitia'], 'blocks' => [
                        ['text', __('Cognitia is a rule-based expert system. Its knowledge base stores the scoring algorithm as IF–THEN rules. The inference engine matches the facts (total score and child age) against these rules and shows which rules fired. It does not use artificial intelligence or machine learning.')],
                        ['rule'],
                        ['text', __('The AQ-Child is scored the same transparent way: each answer is scored from the published key, the scores are added up, and the total is compared with the published cut-off. Every AQ-Child result shows its score, the cut-off and its source.')],
                        ['text', __('Caregivers, educators and other observers invited by the parent can record observations from different environments. These observations give context to the parent and any professional they consult. They are not part of the M-CHAT-R or the AQ-Child and are never added to any score.')],
                        ['infographic', 'observers'],
                    ]],
                ],
            ],
            [
                'slug' => 'what-happens-next',
                'scene' => 'talking-with-doctor',
                'title' => __('What happens next?'),
                'short' => __('Next steps'),
                'summary' => __('From a concern or a screening result to assessment, early intervention and support in Malaysia.'),
                'art' => 'map-pin',
                'tint' => 'bg-child-soft',
                'ink' => 'text-child-ink',
                'photo' => ['father-daughter.jpg', 900, 1350, __('A father carrying his young daughter on his shoulders')],
                'next' => 'family-learning',
                'articles' => [
                    ['id' => 'the-path', 'title' => __('The usual path'), 'summary' => __('Every family\'s path is different. These are the usual steps.'), 'sources' => ['cdc-milestones', 'cdc-screening', 'who-autism'], 'blocks' => [
                        ['path'],
                        ['callout', __('If you or the doctor are concerned, ask about early intervention services at the same time as you ask for a referral to a specialist.')],
                    ]],
                    ['id' => 'assessment', 'title' => __('Professional assessment'), 'summary' => __('How autism is diagnosed, and who can diagnose it.'), 'sources' => ['cdc-about'], 'blocks' => [
                        ['text', __('There is no medical test like a blood test. An experienced professional looks at your child\'s behaviour and development to make a diagnosis.')],
                        ['text', __('Professionals who can diagnose autism include developmental paediatricians, child neurologists, and child psychologists or psychiatrists. A diagnosis by an experienced professional can be considered reliable by age 2.')],
                    ]],
                    ['id' => 'early-intervention', 'title' => __('Early intervention'), 'summary' => __('Support that starts early can make a real difference for the child and the family.'), 'sources' => ['who-autism', 'cdc-milestones'], 'blocks' => [
                        ['text', __('Timely access to early, evidence-based psychosocial interventions can improve how autistic children communicate and interact socially. WHO notes this can also improve the well-being and quality of life of their caregivers.')],
                        ['text', __('Ask your child\'s doctor or a specialist about early intervention services for your child.')],
                    ]],
                    ['id' => 'support-in-malaysia', 'title' => __('Support in Malaysia'), 'summary' => __('OKU registration, community rehabilitation (PDK) and NASOM programmes.'), 'sources' => ['jkm-oku', 'jkm-pdk', 'nasom'], 'blocks' => [
                        ['resources', [
                            [__('OKU registration (JKM)'), __('Registering as a person with disabilities (OKU) helps plan services such as early intervention and education. Autism is listed under learning disabilities. Register at any district welfare office (Pejabat Kebajikan Masyarakat Daerah) or online.'), 'https://www.jkm.gov.my/main/article/pendaftaran-orang-kurang-upaya-oku', 'identification'],
                            [__('Community rehabilitation (PDK)'), __('Program Pemulihan Dalam Komuniti centres run by community organisations, with JKM. Some act as early intervention centres for children. Apply through your nearest PDK.'), 'https://www.jkm.gov.my/main/article/program-pemulihan-dalam-komuniti-pdk', 'home-modern'],
                            [__('NASOM'), __('The National Autism Society of Malaysia, a non-profit founded by parents and professionals in 1986. It runs early intervention programmes for children and offers assessment and therapy services.'), 'https://www.nasom.org.my/', 'heart'],
                        ]],
                        ['text', __('Eligibility, documents and fees are set by each organisation. Check their websites or contact them before you go.')],
                    ]],
                    ['id' => 'find-support', 'title' => __('Find professional support near you'), 'summary' => __('Parents with a Cognitia account can find government clinics and hospitals nearby.'), 'sources' => ['cognitia'], 'blocks' => [
                        ['text', __('Find professional support lists Klinik Kesihatan and hospitals from the Ministry of Health facility list, near a postcode or town, grouped into a first check at a clinic and a specialist assessment. It lists contacts only and does not book or recommend.')],
                    ]],
                ],
            ],
            [
                'slug' => 'family-learning',
                'scene' => 'family-welcome',
                'title' => __('Family learning'),
                'short' => __('Family'),
                'summary' => __('For parents, grandparents, caregivers and educators who care for young children.'),
                'art' => 'users',
                'tint' => 'bg-sky-soft',
                'ink' => 'text-sky-ink',
                'photo' => ['grandma-cat.jpg', 900, 572, __('A grandmother and a child gently petting a white cat')],
                'next' => 'autism-101',
                'tabs' => ['label' => __('I am…'), 'chip' => __('Tips for you'), 'ids' => ['parents', 'grandparents-caregivers', 'educators']],
                'articles' => [
                    ['id' => 'parents', 'art' => 'heart', 'title' => __('For parents'), 'summary' => __('You know your child best. Your observations matter.'), 'sources' => ['cdc-milestones', 'cognitia'], 'blocks' => [
                        ['list', [
                            __('Learn the milestones for your child\'s age and notice what they can do.'),
                            __('Write down what you see, with the date and where it happened. Short notes help a doctor.'),
                            __('If you are worried, talk to a doctor early. You do not need to be certain first.'),
                            __('Bring your notes, your child\'s health record book and any screening results to appointments.'),
                        ]],
                    ]],
                    ['id' => 'grandparents-caregivers', 'art' => 'smile', 'title' => __('For grandparents and caregivers'), 'summary' => __('You see the child in many everyday moments that parents may miss.'), 'sources' => ['cognitia', 'who-autism'], 'blocks' => [
                        ['list', [
                            __('Share what you notice during meals, naps, play and outings with the child\'s parents.'),
                            __('Describe what the child did, rather than giving it a label.'),
                            __('Check what you hear against trusted sources. For example, vaccines do not cause autism.'),
                            __('With Cognitia, a parent can invite you to record your own observations, which stay separate from anyone else\'s.'),
                        ]],
                        ['infographic', 'observers'],
                        ['link', __('Read the common misconceptions'), 'autism-101', 'misconceptions'],
                    ]],
                    ['id' => 'educators', 'art' => 'graduation-cap', 'title' => __('For educators'), 'summary' => __('Taska and tadika teachers see how a child plays and joins in with other children.'), 'sources' => ['cdc-signs', 'cognitia'], 'blocks' => [
                        ['list', [
                            __('You see the child with other children, which is hard to see at home.'),
                            __('Share specific, kind observations with the parents, such as how the child joins group activities.'),
                            __('Leave diagnosis to health professionals. Your role is to describe, not to decide.'),
                            __('With Cognitia, a parent can invite you as an educator to record observations from childcare.'),
                        ]],
                    ]],
                    ['id' => 'rights-and-wellbeing', 'art' => 'shield-check', 'title' => __('Respect, rights and looking after yourself'), 'summary' => __('Autistic people have the same right to good health care, and caregivers need support too.'), 'sources' => ['who-autism'], 'blocks' => [
                        ['text', __('All people, including autistic people, have the right to the highest attainable standard of physical and mental health. Autistic people are often subject to stigma and discrimination, and families can help by speaking about autism with respect.')],
                        ['text', __('WHO includes support for caregivers in its work on autism, including training for caregivers of children with developmental delays and disabilities.')],
                    ]],
                ],
            ],
        ];
    }
}
