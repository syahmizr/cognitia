# External sources and integrations

Checked 26 November 2026. No paid API, subscription or API key is used.

## Support directory

| Source | What exists | Licence or terms | How Cognitia uses it |
|---|---|---|---|
| Ministry of Health facilities (`facilities_master.csv`, MoH GitHub) | Downloadable CSV | Open data | Imported with `php artisan cognitia:import-moh-facilities` (existing). |
| JKM Community Rehabilitation Programme (PDK): jkm.gov.my/main/location/pdk | HTML list of about 595 centres, filterable by state and district. No download, export or API. | Footer: "Hak Cipta Terpelihara". No reuse licence found. | **Link only.** No records copied. An administrator can import PDK centres only from a file JKM has given written permission for (Admin, Support directory, Import CSV, into a source marked "permission granted" with the permission reference). |
| JKM District Social Welfare Offices (PKMD) | HTML list of 134 offices. No download. | As above | Link only. |
| JKM OKU services page (OKU registration, PDK, PKS, Taman Sinar Harapan, autism fee subsidy) | Information page. No list of PKS centres was found. | As above | Link only. PKS appears as a provider category for authorised imports or curated entries. |
| NASOM, NECIC, MASH, MSCP | Organisation websites and directories | No reuse licence | Link only. |
| data.gov.my | API exists (CC BY 4.0, 4 requests a minute). `population_district` returned no rows; no PDK, OKU or welfare dataset found. | CC BY 4.0 | Not used. No feature needed population data, and the brief forbids using it for risk or prevalence. |
| OpenStreetMap tiles | Existing map | ODbL, attribution shown | Existing. |

Administrators review family correction reports before any listing changes, and an import never overwrites a listing an administrator has verified.

## Educational resources

| Source | Licence | Use |
|---|---|---|
| WHO Caregiver Skills Training: programme page and publications 9789240048836, 9789240048911, 9789240120983 | CC BY-NC-SA 3.0 IGO | Described in Cognitia's own words; linked. Not copied. English only. |
| CDC Learn the Signs. Act Early. (milestones, "Concerned?", Early Intervention) | US public domain; credit CDC, no endorsement, do not change substantive content | Linked, with "Source: CDC" and a non-endorsement note. Marked as not Malaysian clinical standards. Links to CDC's milestone app and photo and video library were removed, so families are not sent to an outside app or video service. |
| CDC "What You Can Do for Your [age]" lists (1 year to 4 years) | As above | The 14 seeded parent activities are adapted from these lists. Each names its CDC page. Reviewed by the Cognitia team against the source; a qualified reviewer should check them before real use. |
| Ministry of Health autism page | Not verified | Not linked. |

## Browser features

- **Read aloud:** `speechSynthesis` (Web Speech API) with exactly one voice per language: a Google English voice for English pages and Google Bahasa Indonesia for Malay pages. These are the browser's online Google voices, so the public text being read is sent to Google's speech service. Read-aloud appears only on public pages, and only where the browser has that voice (Chrome and Edge on desktop).
- **Voice notes on observations:** `MediaRecorder`. The observer records their own description of what the child did (up to three minutes). The file is uploaded only when the observation is submitted, stored on the private disk (`storage/app/private/voice-notes/{child}`), and played only through an authorised route (the parent and the observer who recorded it). It is deleted with the observation or the child's profile.
- **Offline:** `public/sw.js` keeps only site files, the offline page and Learning Hub pages a reader saves. Saved pages are fetched without cookies, so they are the public version. Private pages are never cached.
- **Calendar:** `.ics` file and a Google Calendar template link, in the Asia/Kuala_Lumpur time zone, titled "Appointment" with no child details.
- **Sharing:** `wa.me` links, the Web Share API and copy link, for public pages only.
