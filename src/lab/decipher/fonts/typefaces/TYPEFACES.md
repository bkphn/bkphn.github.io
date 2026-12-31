# Decipher profile typefaces

The following local WOFF files are character subsets of the indicated upstream fonts (not modified glyph drawings). They retain the original copyright/license metadata and are renamed to distinguish the subsets. Noto and Gveret Levin are SIL OFL 1.1; DejaVu uses the Bitstream Vera/DejaVu license. The accompanying license notices apply.

- Noto: https://github.com/notofonts/noto-fonts
- Noto CJK: https://github.com/notofonts/noto-cjk
- DejaVu: https://dejavu-fonts.github.io/License.html
- Gveret Levin: https://github.com/AlefAlefAlef/gveret-levin (font from https://github.com/google/fonts/tree/main/ofl/gveretlevin)

`data/alphabets.json` contains optional `typefaces` arrays. A `typefaces` array in a letter record overrides the alphabet default; an empty array hides the section. Values are registered in `PROFILE_TYPEFACE_LABELS` in app.js and match CSS selectors. The WOFF files cover the current catalogue only. When adding characters to these alphabets, regenerate the applicable subsets or add letter-specific overrides for unsupported faces. No artificial italic/bold synthesis is used.

| File | Upstream face | Version | Copyright |
|---|---|---|---|
| `western-italic.woff` | Noto Serif Italic | Version 2.004; ttfautohint (v1.8.3) -l 8 -r 50 -G 200 -x 14 -D latn -f none -a qsq -X "" | Copyright 2015 Google LLC. All Rights Reserved. |
| `western-sans.woff` | Noto Sans Regular | Version 2.004; ttfautohint (v1.8.3) -l 8 -r 50 -G 200 -x 14 -D latn -f none -a qsq -X "" | Copyright 2015 Google LLC. All Rights Reserved. |
| `western-mono.woff` | Noto Sans Mono Regular | Version 2.006; ttfautohint (v1.8.3) -l 8 -r 50 -G 200 -x 14 -D latn -f none -a qsq -X "" | Copyright 2015 Google LLC. All Rights Reserved. |
| `western-bold.woff` | Noto Serif Bold | Version 2.004; ttfautohint (v1.8.3) -l 8 -r 50 -G 200 -x 14 -D latn -f none -a qsq -X "" | Copyright 2015 Google LLC. All Rights Reserved. |
| `armenian-serif.woff` | Noto Serif Armenian Regular | Version 2.005; ttfautohint (v1.8.3) -l 8 -r 50 -G 200 -x 14 -D armn -f none -a qsq -X "" | Copyright 2015-2019 Google LLC. All Rights Reserved. |
| `armenian-sans.woff` | DejaVu Sans | Version 2.37 | Copyright (c) 2003 by Bitstream, Inc. All Rights Reserved.
Copyright (c) 2006 by Tavmjong Bah. All Rights Reserved.
DejaVu changes are in public domain
 |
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
