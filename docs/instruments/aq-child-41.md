# Screening instruments: source inspection and item mapping

Checked 25 Nov 2026 against the three documents supplied by the project owner:

1. `AQ_Child_Malay.pdf`: "Soal Selidik Tingkah Laku dan Personaliti Bagi Kanak-Kanak, Universiti Cambridge", 50 items, ©BA-SBC-SW-CA.
2. `11mjms2806_oa.pdf`: Hashmi SI, Ah Gang GC, Sombuling A, Md Nawi NH, Megat Ahmad PH (2021). *Psychometric properties and factor structure of the Malay autism spectrum quotient: children's version.* Malays J Med Sci 28(6):108–120. doi:10.21315/mjms2021.28.6.11.
3. `M-CHAT-R_ENGLISH.pdf`: M-CHAT-R/F, © 2009 Robins, Fein & Barton, terminology update 4 March 2025.

## 1. AQ-Child: which 41 items

The paper removed nine items "where the mean score of typically developing children (TD) was higher than that of children with ASD" (p. 114, repeated p. 118): **9, 13, 21, 23, 24, 29, 30, 43 and 49**. The 41 retained items keep their original order. Cognitia shows them numbered 1 to 41 and stores the original number with each one (`checklist_items.source_item_number`).

| Shown as | Original item | Malay question (verbatim from the supplied form) | Paper's English label (Table 2) | Verification |
|---|---|---|---|---|
| 1 | 1 | Anak anda lebih suka melakukan perkara dengan orang lain berbanding dengan diri sendiri. | Prefer do things with others rather than on her/his own | Matches. The paper quotes a slightly different Malay wording (Table 5); see D3 |
| 2 | 2 | Anak anda lebih suka melakukan sesuatu dengan cara yang sama dan berulang kali. | Do things the same way over and over | Matches |
| 3 | 3 | Jika anak anda cuba membayangkan sesuatu, dia mendapati sangat mudah untuk membina gambaran dalam mindanya. | Finds it very easy to create a picture in her/his mind | Matches. The paper quotes different Malay wording; see D3 |
| 4 | 4 | Anak anda seringkali memberi fokus yang mendalam terhadap sesuatu perkara sehingga mengabaikan perkara lain. | Strongly absorbed in one thing that loses sight of other things | Matches |
| 5 | 5 | Anak anda sering mengenalpasti bunyi-bunyi kecil yang tidak dapat dikesan oleh orang lain. | Notices small sounds when others do not | Matches, identical to the paper's Malay quote |
| 6 | 6 | Anak anda kebiasaannya akan perhatikan nombor rumah atau perkara yang hampir sama. | Notices numbers or strings of information | Matches in meaning |
| 7 | 7 | Anak anda menghadapi kesukaran memahami peraturan untuk bertingkah laku secara sopan. | Is impolite, even though s/he thinks it is polite | **Meaning differs**; see D4 |
| 8 | 8 | Apabila anak anda membaca cerita, dia dengan mudah membayangkan bagaimana rupa bentuk watak seperti dalam cerita. | Can easily imagine what story characters look like | Matches |
| 9 | 10 | Dalam kumpulan sosial, anak anda mudah mengikuti perbualan dari beberapa orang yang berbeza. | Can easily keep track of several conversations | Matches |
| 10 | 11 | Anak anda mendapati situasi sosial adalah mudah. | Finds social situations easy | Matches |
| 11 | 12 | Anak anda cenderung untuk mengenalpasti sesuatu dengan terperinci berbanding orang lain. | Notices details that others do not | Matches |
| 12 | 14 | Anak anda mudah mereka cipta cerita. | Finds making up stories easy | Matches |
| 13 | 15 | Anak anda lebih tertarik kepada orang berbanding perkara lain. | Drawn more strongly to people than to things | Matches |
| 14 | 16 | Anak anda cenderung untuk mempunyai minat yang sangat kuat di mana dia akan kecewa sekiranya tidak dapat diteruskan. | Tends to have very strong interests | Matches |
| 15 | 17 | Anak anda seronok dengan perbualan sosial. | Enjoys social chit-chat | Matches |
| 16 | 18 | Apabila anak anda bercakap, ia selalunya tidak mudah difahami oleh orang lain. | Does not let others get a word in edgeways | **Meaning differs**; see D4 |
| 17 | 19 | Anak anda teruja dengan nombor. | Fascinated by numbers | Matches |
| 18 | 20 | Apabila anak anda membaca cerita, dia mendapati kesukaran untuk memahami niat atau perasaan watak. | Finds it difficult to work out the characters' intentions | Matches |
| 19 | 22 | Anak anda mendapati sukar untuk membina persahabatan baru. | Finds it hard to make new friends | Matches |
| 20 | 25 | Anak anda tidak berasa kecewa sekiranya rutin hariannya terganggu. | Gets upset when daily routine is disturbed | **Opposite polarity**; see D4 |
| 21 | 26 | Anak anda tidak tahu untuk mengekalkan sesuatu perbualan dengan rakan sebaya. | Does not know how to keep up a conversation | Matches |
| 22 | 27 | Anak anda mendapati mudah untuk "membaca perkara tersirat" apabila seseorang berbual dengannya. | Finds it easy to 'read between the lines' | Matches |
| 23 | 28 | Anak anda selalunya lebih memberi perhatian kepada keseluruhan gambaran berbanding perincian kecil. | Concentrates on the whole picture rather than details | Matches |
| 24 | 31 | Anak anda boleh mengenalpasti apabila seseorang bosan mendengarnya. | Knows how to tell if someone bored | Matches |
| 25 | 32 | Anak anda mendapati mudah untuk melakukan secara berulang kali antara aktiviti yang berbeza. | Finds it easy to do more than one thing at once | **Meaning differs**; see D4 |
| 26 | 33 | Apabila anak anda bercakap di telefon, dia tidak pasti bila gilirannya untuk bercakap. | Does not know when it is their turn on the phone | Matches |
| 27 | 34 | Anak anda seronok melakukan sesuatu perkara secara spontan. | Enjoys doing things spontaneously | Matches |
| 28 | 35 | Anak anda sering menjadi orang terakhir untuk memahami makna sesuatu jenaka. | Often the last to understand a joke | Matches |
| 29 | 36 | Anak anda mudah memahami apa yang difikirkan atau dirasai oleh orang lain dengan hanya melihat pada wajah mereka. | Finds it easy to work out feelings by looking at faces | Matches |
| 30 | 37 | Sekiranya ada gangguan, anak anda boleh kembali kepada apa yang dilakukannya dengan cepat. | Can switch back after an interruption | Matches |
| 31 | 38 | Anak anda bagus dalam perbualan sosial. | Good at social chit-chat | Matches |
| 32 | 39 | Orang di sekeliling kerap memberitahu anak anda bahawa dia asyik melakukan sesuatu perkara yang sama secara berterusan. | Keeps going on and on about the same thing | Close ("doing" rather than "talking about") |
| 33 | 40 | Semasa anak anda berada di prasekolah, dia seronok bermain permainan olok-olok bersama kanak-kanak lain. | Enjoyed playing games involving pretending | Matches |
| 34 | 41 | Anak anda suka mengumpul maklumat tentang perkara yang berbentuk kategori (contoh, jenis kereta, jenis burung, jenis kereta api, jenis tumbuh-tumbuhan dan lain-lain). | Likes to collect information | Matches |
| 35 | 42 | Anak anda mendapati sukar untuk membayangkan dirinya menjadi orang lain. | Finds it difficult to imagine being someone else | Matches |
| 36 | 44 | Anak anda seronok pada acara sosial. | Enjoys social occasions | Matches |
| 37 | 45 | Anak anda mendapati sukar untuk menjangka niat orang lain. | Finds it difficult to work out people's intentions | Matches |
| 38 | 46 | Situasi baru membuat anak anda cemas. | New situations make him/her anxious | Truncated on the form ("tuasi baru…"); wording confirmed by Dr Nurul Hudani Md Nawi; see D5 |
| 39 | 47 | Anak anda seronok berjumpa dengan orang baru. | Enjoys meeting new people | Matches |
| 40 | 48 | Anak anda bagus untuk tidak menyakiti perasaan orang lain. | Is a good diplomat | Matches in meaning |
| 41 | 50 | Anak anda mendapati sangat mudah bermain bersama kanak-kanak lain yang melibatkan permainan olok-olok. | Finds it easy to play games that involve pretending | Matches |

Excluded and not shown: 9 (dates), 13 (library or party), 21 (fiction), 23 (patterns), 24 (cinema or museum), 29 (phone numbers), 30 (small changes), 43 (planning), 49 (birthdays).

## 2. AQ-Child: scoring as documented

- Four response options. The form prints them as *Sangat Setuju / Setuju / Tidak Setuju / Sangat Tidak Setuju*. The paper calls them definitely agree, slightly agree, slightly disagree and definitely disagree, each scored 0 to 3 (p. 109, p. 112).
- 41 items, so the total ranges from 0 to 123.
- Cut-off: **63** (Table 6: sensitivity 0.93, specificity 0.99; 53 and 73 are also reported). At 63, 95% of children with ASD scored at or above it, against 1.5% of typically developing children (p. 116).
- Missing answers: incomplete questionnaires were excluded from the analysis (p. 111), so Cognitia requires all 41 answers.
- Subscales: the two-component structure (Table 5) contains labelling errors (D6) and leaves items 25, 31, 37 and 41 unassigned. Cognitia reports the total only.

## 2a. AQ-Child: item scoring used by Cognitia

This mapping is **derived for Cognitia** and is not a separately published 41-item scoring manual. It combines two sources:

- The **item set and cut-off** come from Hashmi et al. (2021).
- Each item's **scoring direction** is copied from the original 50-item ARC scoring key: "The Child Autism Spectrum Quotient (AQ), Ages 4-11: Scoring Key" (Auyeung, Baron-Cohen, Wheelwright & Allison), © MRC-BA/SBC/SJW/CLA Feb 2008. Its listing page is https://www.autismresearchcentre.com/tests/autism-spectrum-quotient-aq-child/.

Patterns:

- **Pattern A** (agree scores high): Sangat Setuju 3, Setuju 2, Tidak Setuju 1, Sangat Tidak Setuju 0.
- **Pattern B** (disagree scores high): Sangat Setuju 0, Setuju 1, Tidak Setuju 2, Sangat Tidak Setuju 3.

The total is the sum of the 41 item scores, from 0 to 123. A total of 63 or more is reported as reaching the cut-off.

| Shown as | Original item | ARC key wording | Pattern | SS | S | TS | STS |
|---|---|---|---|---|---|---|---|
| 1 | 1 | prefers to do things with others rather than on her/his own | B | 0 | 1 | 2 | 3 |
| 2 | 2 | prefers to do things the same way over and over again | A | 3 | 2 | 1 | 0 |
| 3 | 3 | finds it very easy to create a picture in her/his mind | B | 0 | 1 | 2 | 3 |
| 4 | 4 | gets so strongly absorbed in one thing that s/he loses sight of other things | A | 3 | 2 | 1 | 0 |
| 5 | 5 | often notices small sounds when others do not | A | 3 | 2 | 1 | 0 |
| 6 | 6 | usually notices house numbers or similar strings of information | A | 3 | 2 | 1 | 0 |
| 7 | 7 | has difficulty understanding rules for polite behaviour | A | 3 | 2 | 1 | 0 |
| 8 | 8 | can easily imagine what the characters might look like | B | 0 | 1 | 2 | 3 |
| 9 | 10 | can easily keep track of several different people's conversations | B | 0 | 1 | 2 | 3 |
| 10 | 11 | finds social situations easy | B | 0 | 1 | 2 | 3 |
| 11 | 12 | tends to notice details that others do not | A | 3 | 2 | 1 | 0 |
| 12 | 14 | finds making up stories easy | B | 0 | 1 | 2 | 3 |
| 13 | 15 | is drawn more strongly to people than to things | B | 0 | 1 | 2 | 3 |
| 14 | 16 | has very strong interests, which s/he gets upset about if s/he can't pursue | A | 3 | 2 | 1 | 0 |
| 15 | 17 | enjoys social chit-chat | B | 0 | 1 | 2 | 3 |
| 16 | 18 | when s/he talks, it isn't always easy for others to get a word in edgeways | A | 3 | 2 | 1 | 0 |
| 17 | 19 | is fascinated by numbers | A | 3 | 2 | 1 | 0 |
| 18 | 20 | finds it difficult to work out the characters' intentions or feelings | A | 3 | 2 | 1 | 0 |
| 19 | 22 | finds it hard to make new friends | A | 3 | 2 | 1 | 0 |
| 20 | 25 | it does not upset him/her if his/her daily routine is disturbed | B | 0 | 1 | 2 | 3 |
| 21 | 26 | doesn't know how to keep a conversation going with her/his peers | A | 3 | 2 | 1 | 0 |
| 22 | 27 | finds it easy to "read between the lines" | B | 0 | 1 | 2 | 3 |
| 23 | 28 | concentrates more on the whole picture, rather than the small details | B | 0 | 1 | 2 | 3 |
| 24 | 31 | knows how to tell if someone listening is getting bored | B | 0 | 1 | 2 | 3 |
| 25 | 32 | finds it easy to go back and forth between different activities | B | 0 | 1 | 2 | 3 |
| 26 | 33 | is not sure when it's her/his turn to speak on the phone | A | 3 | 2 | 1 | 0 |
| 27 | 34 | enjoys doing things spontaneously | B | 0 | 1 | 2 | 3 |
| 28 | 35 | is often the last to understand the point of a joke | A | 3 | 2 | 1 | 0 |
| 29 | 36 | finds it easy to work out what someone is thinking or feeling from their face | B | 0 | 1 | 2 | 3 |
| 30 | 37 | can switch back to what s/he was doing very quickly after an interruption | B | 0 | 1 | 2 | 3 |
| 31 | 38 | is good at social chit-chat | B | 0 | 1 | 2 | 3 |
| 32 | 39 | people often tell her/him that s/he keeps going on and on about the same thing | A | 3 | 2 | 1 | 0 |
| 33 | 40 | used to enjoy playing pretend games with other children in preschool | B | 0 | 1 | 2 | 3 |
| 34 | 41 | likes to collect information about categories of things | A | 3 | 2 | 1 | 0 |
| 35 | 42 | finds it difficult to imagine what it would be like to be someone else | A | 3 | 2 | 1 | 0 |
| 36 | 44 | enjoys social occasions | B | 0 | 1 | 2 | 3 |
| 37 | 45 | finds it difficult to work out people's intentions | A | 3 | 2 | 1 | 0 |
| 38 | 46 | new situations make him/her anxious | A | 3 | 2 | 1 | 0 |
| 39 | 47 | enjoys meeting new people | B | 0 | 1 | 2 | 3 |
| 40 | 48 | is good at taking care not to hurt other people's feelings | B | 0 | 1 | 2 | 3 |
| 41 | 50 | finds it very easy to play games with children that involve pretending | B | 0 | 1 | 2 | 3 |

Pattern A: 19 items (2, 4, 5, 6, 7, 12, 16, 18, 19, 20, 22, 26, 33, 35, 39, 41, 42, 45, 46). Pattern B: 22 items (1, 3, 8, 10, 11, 14, 15, 17, 25, 27, 28, 31, 32, 34, 36, 37, 38, 40, 44, 47, 48, 50).

How this is tested:

- `tests/Unit/AqChildScoringKeyTest.php` checks every one of the 41 items against all four answers, using a table transcribed separately from the ARC key.
- `tests/Feature/Screening/AqChildTest.php` checks the stored item directions and whole questionnaires: every answer "Sangat Setuju" totals 57; "Setuju" 60; "Tidak Setuju" 63; "Sangat Tidak Setuju" 66.
- Passing these tests shows that Cognitia applies the mapping correctly. It is not evidence of clinical validity.

## 3. Discrepancies and missing information

- **D1. Scoring direction: resolved on 25 Nov 2026 with the ARC key (section 2a).** The paper gives one coding, "definitely agree = 0 … definitely disagree = 3" (p. 112), and lists only items 1, 3, 8, 10, 11 and 14 as reverse-scored (p. 109).
  - Applied literally, agreeing with autistic-trait items such as item 2 ("does things the same way over and over") would score 0. That contradicts the paper's statements that higher scores indicate ASD, and its own item means (Table 2).
  - The list of reverse items also looks incomplete. Many other items are worded so that agreeing describes typical behaviour, for example 15, 17, 27, 31, 36, 38, 44, 47 and 50.
  - The per-item scoring key therefore cannot be determined from the paper. Cognitia uses the original ARC key for every retained item instead.
  - The paper's six reverse items are all Pattern B in the ARC key. They are a subset of its 22 Pattern B items, not the complete list.
- **D2. Age range.**
  - The paper states the 41-item version was designed for and studied in children aged 6 to 12 (abstract, p. 108; discussion, p. 118). In the sample, typically developing children were 6 to 10 and children with ASD were 7 to 12.
  - The form's own instruction says "4 years and above", and the original AQ-Child covers 4 to 11.
  - Cognitia uses 6 to 12 years: 72 to 155 months, until the day before the 13th birthday. That instruction line is left out of the on-screen instructions.
- **D3. Two Malay wordings.** For items 1 and 3, the Malay quoted in the paper (Table 5) differs from the supplied form. Example: "Adakah anak anda lebih suka melakukan sesuatu perkara…" in the paper against "Anak anda lebih suka melakukan perkara…" on the form. Cognitia uses the supplied form, as instructed. Please confirm that the form is the version used in the validation study.
- **D4. Malay meaning differs from the paper's English label** for items 7, 18, 25 and 32. Checked against the ARC key's own wording:
  - Items 7, 25 and 32 match the ARC wording. The paper's labels were the paraphrases. Item 25, "It does not upset him/her if his/her daily routine is disturbed", is Pattern B, which fits the Malay "tidak berasa kecewa".
  - Item 18 still reads differently: the Malay says the child is "not easily understood", while the ARC key says "it isn't always easy for others to get a word in edgeways". Both describe a difficulty, so the direction (Pattern A) is the same. The wording is kept verbatim.
- **D5. Item 46 was truncated in the authorised form itself. Resolved 25 Nov 2026.**
  - Page 3 of the supplied 50-item Malay form prints "46. tuasi baru membuat anak anda cemas." in both its text layer and the page image.
  - The MJMS paper does not quote item 46 in Malay. It gives only the English "New situations make him/her anxious" (Table 2), and the ARC key reads the same.
  - The full wording, **"Situasi baru membuat anak anda cemas."**, was confirmed by Dr Nurul Hudani Md Nawi (corresponding author of the validation study), as relayed by the project owner on 25 Nov 2026.
  - Only the missing letters were restored. The meaning is unchanged and the item remains Pattern A.
- **D6. Errors inside the paper's tables.**
  - Table 5 gives AQ27 the label "Drawn more strongly to people than to things", which belongs to AQ15.
  - It gives AQ22 the label "Does not know how to keep up a conversation", which belongs to AQ26.
  - These do not affect item selection, which comes from p. 114.

## 4. M-CHAT-R: English and Malay

| | Malay (in Cognitia since Nov 2026) | English (supplied) |
|---|---|---|
| Version | Malay v2, rev. 10 Aug 2018 | Terminology update, 4 Mar 2025 |
| Items | 20, same order | 20, same order; each item matches the Malay item with the same number |
| Answers | Ya / Tidak | Yes / No |
| Items where "yes" scores | 2, 5, 12 | 2, 5, 12 |
| Bands | 0–2, 3–7, 8–20 | 0–2, 3–7, 8–20 |
| Follow-Up | 2 or more items still failed = screen positive | Same |
| Wording of bands | "risiko" (risk) | "likelihood"; MODERATE rather than medium |
| Age | 16–30 months | 16–30 months for the M-CHAT-R; the Follow-Up has been studied up to 48 months |

The items, their order and the scoring are identical, so both languages use the existing rule set. Cognitia still labels the bands "low / medium / high risk" in both languages. Changing them to the 2025 "likelihood" terms is a wording decision left to the project owner. The English scoring text contains the typo "by0 the Follow-Up" ("bypass"); it is not shown to parents.
