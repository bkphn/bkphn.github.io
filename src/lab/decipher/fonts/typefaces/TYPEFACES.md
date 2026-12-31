# Decipher profile typefaces

Except for the unmodified Arian AMU TTF, the following local WOFF files are character subsets of the indicated upstream fonts (not modified glyph drawings). They retain the original copyright/license metadata and are renamed to distinguish the subsets. Noto and Gveret Levin are SIL OFL 1.1; DejaVu uses the Bitstream Vera/DejaVu license. The accompanying license notices apply.

- Noto: https://github.com/notofonts/noto-fonts
- Noto CJK: https://github.com/notofonts/noto-cjk
- DejaVu: https://dejavu-fonts.github.io/License.html
- Arian AMU: Ruben Hakobyan (Tarumian), [font and permission notice in the Armenian font collection](https://github.com/lecramyajiv/fonts-armenian-extra/tree/main). Original font version 4.003, included unmodified; see `Arian-AMU-LICENSE.txt` and `Arian-AMU-OFL.txt` (the embedded license).
- Gveret Levin: https://github.com/AlefAlefAlef/gveret-levin (font from https://github.com/google/fonts/tree/main/ofl/gveretlevin)

`data/alphabets.json` contains optional `typefaces` arrays. A `typefaces` array in a letter record overrides the alphabet default; an empty array hides the section. Values are registered in `PROFILE_TYPEFACE_LABELS` in app.js and match CSS selectors. The WOFF subsets cover the current catalogue only. When adding characters to these alphabets, regenerate the applicable subsets or add letter-specific overrides for unsupported faces. No artificial italic/bold synthesis is used.

| File | Upstream face | Version | Copyright |
|---|---|---|---|
| `western-italic.woff` | Noto Serif Italic | Version 2.004; ttfautohint (v1.8.3) -l 8 -r 50 -G 200 -x 14 -D latn -f none -a qsq -X "" | Copyright 2015 Google LLC. All Rights Reserved. |
| `western-sans.woff` | Noto Sans Regular | Version 2.004; ttfautohint (v1.8.3) -l 8 -r 50 -G 200 -x 14 -D latn -f none -a qsq -X "" | Copyright 2015 Google LLC. All Rights Reserved. |
| `armenian-serif.woff` | Noto Serif Armenian Regular | Version 2.005; ttfautohint (v1.8.3) -l 8 -r 50 -G 200 -x 14 -D armn -f none -a qsq -X "" | Copyright 2015-2019 Google LLC. All Rights Reserved. |
| `ArianAMU-Regular.ttf` | Arian AMU Regular | Version 4.003 | Copyright (c) 2011 by Ruben Hakobyan (Tarumian). All rights reserved. |
| `hebrew-serif.woff` | Noto Serif Hebrew Regular | Version 2.000; ttfautohint (v1.8.3) -l 8 -r 50 -G 200 -x 14 -D hebr -f none -a qsq -X "" | Copyright 2016 Google Inc. All Rights Reserved. |
| `hebrew-sans.woff` | Noto Sans Hebrew Regular | Version 3.000; ttfautohint (v1.8.3) -l 8 -r 50 -G 200 -x 14 -D hebr -f none -a qsq -X "" | Copyright 2019 Google Inc. All Rights Reserved. |
| `hebrew-hand.woff` | Gveret Levin Regular | Version 2.000; ttfautohint (v1.8.4.7-5d5b) | Copyright 2024 The Gveret Levin Project Authors (https://github.com/AlefAlefAlef/gveret-levin) |
| `hebrew-rashi.woff` | Noto Rashi Hebrew Regular | Version 1.002; ttfautohint (v1.8.3) -l 8 -r 50 -G 200 -x 14 -D hebr -f none -a qsq -X "" | Copyright 2019 Google LLC. All Rights Reserved. |
| `arabic-naskh.woff` | Noto Naskh Arabic Regular | 2.004; ttfautohint (v1.8.3) -l 8 -r 50 -G 200 -x 14 -D arab -f none -a qsq -X "" | Copyright 2019-2020 Google LLC. All Rights Reserved. |
| `arabic-kufi.woff` | Noto Kufi Arabic Regular | Version 2.102; ttfautohint (v1.8.3) -l 8 -r 50 -G 200 -x 14 -D arab -f none -a qsq -X "" | Copyright 2019 Google LLC. All Rights Reserved. |
| `georgian-serif.woff` | Noto Serif Georgian Regular | Version 2.001; ttfautohint (v1.8.3) -l 8 -r 50 -G 200 -x 14 -D geor -f none -a qsq -X "" | Copyright 2019 Google LLC. All Rights Reserved. |
| `georgian-sans.woff` | Noto Sans Georgian Regular | Version 2.001; ttfautohint (v1.8.3) -l 8 -r 50 -G 200 -x 14 -D geor -f none -a qsq -X "" | Copyright 2019 Google LLC. All Rights Reserved. |
| `devanagari-serif.woff` | Noto Serif Devanagari Regular | Version 2.001; ttfautohint (v1.8.3) -l 8 -r 50 -G 200 -x 14 -D deva -f none -a qsq -X "" | Copyright 2019 Google Inc. All Rights Reserved. |
| `devanagari-sans.woff` | Noto Sans Devanagari Regular | Version 2.001; ttfautohint (v1.8.3) -l 8 -r 50 -G 200 -x 14 -D deva -f none -a qsq -X "" | Copyright 2015 Google Inc. All Rights Reserved. |
| `myanmar-serif.woff` | Noto Serif Myanmar Regular | Version 2.001; ttfautohint (v1.8.3) -l 8 -r 50 -G 200 -x 14 -D mymr -f none -a qsq -X "" | Copyright 2016 Google Inc. All Rights Reserved. |
| `myanmar-sans.woff` | Noto Sans Myanmar Regular | Version 2.001; ttfautohint (v1.8.3) -l 8 -r 50 -G 200 -x 14 -D mymr -f none -a qsq -X "" | Copyright 2015 Google Inc. All Rights Reserved. |
| `ethiopic-serif.woff` | Noto Serif Ethiopic Regular | Version 2.000; ttfautohint (v1.8.3) -l 8 -r 50 -G 200 -x 14 -D ethi -f none -a qsq -X "" | Copyright 2017 Google Inc. All Rights Reserved. |
| `ethiopic-sans.woff` | Noto Sans Ethiopic Regular | Version 2.000; ttfautohint (v1.8.3) -l 8 -r 50 -G 200 -x 14 -D ethi -f none -a qsq -X "" | Copyright 2015 Google Inc. All Rights Reserved. |
| `khmer-serif.woff` | Noto Serif Khmer Regular | Version 2.001; ttfautohint (v1.8.3) -l 8 -r 50 -G 200 -x 14 -D khmr -f none -a qsq -X "" | Copyright 2016 Google Inc. All Rights Reserved. |
| `khmer-sans.woff` | Noto Sans Khmer Regular | Version 2.001; ttfautohint (v1.8.3) -l 8 -r 50 -G 200 -x 14 -D khmr -f none -a qsq -X "" | Copyright 2016 Google Inc. All Rights Reserved. |
| `thai-looped.woff` | Noto Looped Thai Regular | Version 1.00; ttfautohint (v1.8.3) -l 8 -r 50 -G 200 -x 14 -D thai -f none -a qsq -X "" | Copyright 2020 Google LLC. All rights reserved |
| `thai-loopless.woff` | Noto Sans Thai Regular | Version 2.000; ttfautohint (v1.8.3) -l 8 -r 50 -G 200 -x 14 -D thai -f none -a qsq -X "" | Copyright 2016 Google Inc. All Rights Reserved. |
| `japanese-serif.woff` | Noto Serif CJK JP | Version 2.003;hotconv 1.1.1;makeotfexe 2.6.0 | © 2017-2024 Adobe (http://www.adobe.com/). |
| `japanese-sans.woff` | Noto Sans CJK JP | Version 2.004;hotconv 1.0.118;makeotfexe 2.5.65603 | © 2014-2021 Adobe (http://www.adobe.com/). |
| `korean-serif.woff` | Noto Serif CJK KR | Version 2.003;hotconv 1.1.1;makeotfexe 2.6.0 | © 2017-2024 Adobe (http://www.adobe.com/). |
| `korean-sans.woff` | Noto Sans CJK KR | Version 2.004;hotconv 1.0.118;makeotfexe 2.5.65603 | © 2014-2021 Adobe (http://www.adobe.com/). |


## Additional typefaces (December 2026)

All new WOFF files are renamed character subsets of openly licensed upstream fonts; the corresponding OFL files accompany them. Existing Japanese subsets now cover Man’yōgana as well. Serbian italic uses the original Noto Serif Italic subset with explicit Serbian language shaping. Round and angular Glagolitic share Shafarik; angular uses the OpenType feature `ss03`.

| File | Upstream face | Version | Copyright |
|---|---|---|---|
| `latin-fraktur.woff` | [UnifrakturMaguntia](https://github.com/google/fonts/tree/main/ofl/unifrakturmaguntia) | Version 2010-11-24  | Copyright (c) 2010 j. 'mach' wust with Reserved Font Name UnifrakturMaguntia.
Copyright (c) 2009 Peter Wiegel.

This Font Software is licensed under the SIL Open Font License, Version 1.1. |
| `latin-uncial.woff` | [Uncial Antiqua](https://github.com/google/fonts/tree/main/ofl/uncialantiqua) | Version 1.000 | Copyright (c) 2011 by Brian J. Bonislawsky DBA Astigmatic (AOETI) (astigma@astigmatic.com), with Reserved
Font Name "Uncial Antiqua" |
| `cyrillic-bulgarian.woff` | [Sofia Sans Regular](https://github.com/google/fonts/tree/main/ofl/sofiasans) | Version 4.101 | Copyright 2019 The Sofia Sans Project Authors (https://github.com/lettersoup/Sofia-Sans) |
| `ocs-ustav.woff` | [Monomakh Regular](https://github.com/slavonic/Monomakh) | Version 1.200; ttfautohint (v1.8.4.7-5d5b) | Copyright 2025 The Monomakh Project Authors (https://github.com/slavonic/Monomakh/) |
| `ocs-synodal.woff` | [Ponomar Regular](https://github.com/slavonic/Ponomar) | Version 1.302; ttfautohint (v1.8.4.7-5d5b) | Copyright 2025 The Ponomar Project Authors (https://github.com/slavonic/ponomar) |
| `glagolitic-shafarik.woff` | [Shafarik Regular](https://github.com/slavonic/Shafarik) | Version 1.002; ttfautohint (v1.8.4.7-5d5b) | Copyright 2025 The Shafarik Project Authors (https://github.com/slavonic/Shafarik.git) |
| `arabic-ruqah.woff` | [Aref Ruqaa Regular](https://github.com/google/fonts/tree/main/ofl/arefruqaa) | Version 1.003 | Copyright 2015-2021 The Aref Ruqaa Project Authors (https://github.com/alif-type/aref-ruqaa), with Reserved Font Name EURM10. |
| `arabic-nastaliq.woff` | [Noto Nastaliq Urdu Regular](https://github.com/google/fonts/tree/main/ofl/notonastaliqurdu) | Version 3.009 | Copyright 2022 The Noto Project Authors (https://github.com/notofonts/nastaliq) |
| `syriac-estrangelo.woff` | [Noto Sans Syriac Regular](https://github.com/google/fonts/tree/main/ofl/notosanssyriac) | Version 3.000 | Copyright 2022 The Noto Project Authors (https://github.com/notofonts/syriac) |
| `syriac-serto.woff` | [Noto Sans Syriac Western Regular](https://github.com/google/fonts/tree/main/ofl/notosanssyriacwestern) | Version 3.001 | Copyright 2022 The Noto Project Authors (https://github.com/notofonts/syriac) |
| `syriac-madnhaya.woff` | [Noto Sans Syriac Eastern Regular](https://github.com/google/fonts/tree/main/ofl/notosanssyriaceastern) | Version 3.001 | Copyright 2022 The Noto Project Authors (https://github.com/notofonts/syriac) |
| `khmer-moul.woff` | [Moul Regular](https://github.com/google/fonts/tree/main/ofl/moul) | Version 8.002; ttfautohint (v1.8.3) | Copyright 2020 The Moul Project Authors (https://github.com/danhhong/Moul) |
| `japanese-hand.woff` | [Klee One Regular](https://github.com/google/fonts/tree/main/ofl/kleeone) | Version 1.100 | Copyright 2020 The Klee Project Authors (https://github.com/fontworks-fonts/Klee) |
| `korean-brush.woff` | [Nanum Brush Script](https://github.com/google/fonts/tree/main/ofl/nanumbrushscript) | Version 1.100;PS 1;hotconv 1.0.57;makeotf.lib2.0.21895 | Copyright © 2010 NHN Corporation. All rights reserved. Font designed by Sandoll Communications Inc. |
| `devanagari-hand.woff` | [Kalam](https://github.com/google/fonts/tree/main/ofl/kalam) | Version 2.001;PS 1.0;hotconv 1.0.79;makeotf.lib2.5.61930; ttfautohint (v1.3) | Copyright (c) 2014 Indian Type Foundry (info@indiantypefoundry.com) |
| `ipa-serif.woff` | [Doulos SIL](https://software.sil.org/doulos/) | Version 6.200 | Copyright (c) 1994-2023 SIL International |
| `ipa-sans.woff` | [Andika](https://software.sil.org/andika/) | Version 6.101 | Copyright (c) 2004-2022 SIL International |
| `sitelen-hand.woff` | [sitelen seli kiwen juniko](https://www.kreativekorp.com/software/fonts/sitelenselikiwen/) | Version 2.3  | Copyright (c) 2022-2026 Rebecca Bettencourt under the Open Font License. |


## Character forms (not additional typefaces)

Arabic positional forms use the existing Noto Naskh Arabic subset; Syriac positional forms use the existing Noto Sans Syriac Estrangelo subset. Joining types are taken from the Unicode 15.1 ArabicShaping.txt data: https://www.unicode.org/Public/15.1.0/ucd/ArabicShaping.txt. ZWJ is used only for shaping previews, not stored as a distinct letter. Hebrew forms use the existing Noto Serif Hebrew subset. Greek and Nabataean forms use the local subsets below under the existing Noto license.

| File | Upstream face | Version | Copyright |
|---|---|---|---|
| `greek-forms.woff` | Noto Serif Regular | Version 2.004; ttfautohint (v1.8.3) -l 8 -r 50 -G 200 -x 14 -D latn -f none -a qsq -X "" | Copyright 2015 Google LLC. All Rights Reserved. |
| `nabataean-forms.woff` | Noto Sans Nabataean Regular | Version 2.000 | Copyright 2018 Google LLC. All Rights Reserved. |

## Alternate Greek letterforms

`greek-alternate.woff` is a renamed subset of Noto Serif Regular (version and license as above), with ordinary Greek codepoints mapped to the alternate glyph outlines available in the original font. This is a collection of alternate letter shapes for the eight relevant character profiles, not a reconstruction of one historical typeface. Neither the catalogue identities nor their Unicode values are changed. All samples preserve uppercase and lowercase where present.

| Letter | Alternate outline(s) | Typographic / palaeographic description |
|---|---|---|
| Beta | ϐ | Curled beta; used medially and finally in French editions of Greek. |
| Epsilon | ϵ | Lunate (semicircular) epsilon. |
| Theta | ϴ, ϑ | Barred capital theta and open lowercase/script theta. |
| Kappa | ϰ | Script kappa, a variant used in handwriting and some typefaces. |
| Pi | ϖ | Minuscule manuscript form, resembling omega with a bar above it. |
| Rho | ϱ | Tailed rho. |
| Upsilon | ϒ | Hooked capital upsilon. |
| Phi | ϕ | Straight/stroked phi, an alternative form also used in Greek publishing. |

References:
- Gerry Leonidas, [Greek type design standards](https://leonidas.net/greek-type-design/typophile-greek-type-design-standards/) (discussion of alternate beta, theta, phi, pi and kappa in handwriting and typography).
- Duke University Libraries, [Greek MS. 15](https://library.duke.edu/sites/default/files/rubenstein/pdf/codex/0015.pdf), p. 5 (omega-shaped minuscule pi).
- Alexey Kryukov, [Old Standard documentation](https://cpan.mirror.uni-erlangen.de/ctan/fonts/oldstandard/doc/oldstand-manual.pdf), section 2.2.3 (alternate beta and theta in national publishing traditions).
- [Unicode 17.0, §7.2 Greek](https://www.unicode.org/versions/Unicode17.0.0/core-spec/chapter-7/) (variation in upsilon and phi; glyph variation in text should be implemented through fonts).
- [Greek and Coptic code chart](https://www.unicode.org/charts/PDF/U0370.pdf), Variant letterforms, descriptive names and representative glyphs.
