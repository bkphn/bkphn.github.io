# Decipher — sources and licenses of the additional local fonts

These are independently published font files used for educational recognition of writing systems. They are not official game or studio fonts. The font licenses are the licenses declared by their authors; they do not imply endorsement by any franchise owner or grant separate rights to its trademarks or works. No graphic assets were extracted from films or games.

All fonts are original, unmodified releases except Decipher SGA (an OFL subset of Fairfax HD) and the Aurebesh AF Canon UCSUR mapping (eight existing digraph glyphs have been assigned PUA codepoints; no outlines were redrawn). The JavaScript and CSS associate the font with the alphabet ID, not with the character's raw Unicode value, so Latin-encoded symbol fonts do not alter Latin text and encodings in other fonts do not collide. PUA or font-specific codes are not official Unicode assignments for those scripts.

| Alphabet | Local file | Source / author | License | Reference for the selected inventory |
| --- | --- | --- | --- | --- |
| Ithkuil | IthkuilBasic.ttf | [Ithkuil Basic](https://github.com/shankarsivarajan/IthkuilBasic); Shankar Sivarajan, based on glyphs by Kevin McCurdy and Zachary Sakowitz; numbers by Pan Kamil | SIL OFL 1.1; license notice extracted from the font name table | [Font character mapping, first page, consonants](https://github.com/shankarsivarajan/IthkuilBasic/blob/master/documentation/character_mapping.pdf); [John Quijada, Script for New Ithkuil, p. 6, Secondary Characters](https://ithkuil.net/Script_for_New_Ithkuil.pdf) |
| Medefaidrin | NotoSansMedefaidrin.ttf | [Noto Project Authors](https://github.com/notofonts/medefaidrin); [Google Fonts distribution](https://github.com/google/fonts/tree/main/ofl/notosansmedefaidrin) | SIL OFL 1.1 | [Unicode 17.0 Medefaidrin code chart, uppercase and lowercase letters](https://www.unicode.org/Public/17.0.0/charts/PDF/U16E40.pdf) |
| Aurebesh | AurebeshAF-Canon-UCSUR.otf | [Aurebesh AF](https://aurekfonts.github.io/?font=AurebeshAF), AurekFonts | CC0 1.0, as declared in the font metadata | [Aurebesh UCSUR proposal](https://www.kreativekorp.com/ucsur/charts/aurebesh.htm), U+E890–E8B1 for all 34 letter names; the original font uses Latin input for the basic 26, with added UCSUR mappings E8AA–E8B1 for the eight already-present digraph glyphs |
| Mandalorian | MandoAF-Regular.otf | [Mando AF](https://aurekfonts.github.io/?font=MandoAF), AurekFonts | CC0 1.0, as declared in the font metadata | Font author's description: based on the Visual Dictionary; 26 Latin-equivalent letters, no fan-added punctuation included |
| Sith (Ur-Kittât) | Ur-Kittat.otf | [Ur Kittat](https://aurekfonts.github.io/index.html?font=UrKittat), Luke Daley | [CC BY-ND 4.0](https://creativecommons.org/licenses/by-nd/4.0/); distributed without modification | Font author's character table: Old Tongue based on Galaxy's Edge merchandise; lowercase input, 26 letters; logos and punctuation excluded |
| Standard Galactic Alphabet | Decipher-SGA.ttf | [Fairfax HD](https://www.kreativekorp.com/software/fonts/fairfaxhd/), Kreative Software | SIL OFL 1.1 | [UCSUR proposal](https://www.kreativekorp.com/ucsur/charts/sga.html), EB40–EB59 |
| Tengwar | AlcarinTengwar-Regular.ttf | [Alcarin Tengwar](https://github.com/Tosche/Alcarin-Tengwar), Toshi Omagari | SIL OFL 1.1 | [Author's character mapping](https://github.com/Tosche/Alcarin-Tengwar/tree/main/Character%20mapping); category Letter, where present in this font's actual cmap. Uses Alcarin's custom PUA, not the CSUR order. |
| Cirth | Constructium.ttf | [Constructium](https://www.kreativekorp.com/software/fonts/constructium/), Kreative Software, fork of SIL Gentium | SIL OFL 1.1 | [UCSUR chart, updated 2008-04-14](https://www.kreativekorp.com/ucsur/charts/PDF/UE080.pdf) and the font's bundled pua.html, entries CIRTH LETTER; note that the [older 1997 CSUR chart](https://evertype.com/standards/csur/cirth.html) has a different order for some of the later characters. |
| pIqaD | Klingon-pIqaD-HaSta.ttf | [Klingon pIqaD HaSta](https://www.evertype.com/fonts/tlh/), Mike Neff (qa'vaj), Michael Everson | SIL OFL 1.1 | [CSUR Klingon registration](https://evertype.com/standards/csur/klingon.html), F8D0–F8E9; Okrand romanization case preserved. |
| Hylian (Breath of the Wild) | Hylian.otf | [Hylian font](https://github.com/aryanpingle/dirdam-fonts/tree/main/zelda), Adrián Jiménez Pascual | [CC BY 4.0](https://creativecommons.org/licenses/by/4.0/); distributed unmodified | [Font documentation, Font glyphs – Hylian and Credits](https://github.com/aryanpingle/dirdam-fonts/blob/main/zelda/README.md); [Hylian Language, Era of the Wild](https://zeldawiki.wiki/wiki/Hylian_%28Language%29); duplicate pairs D/G, E/W, F/R, J/T, O/Z merged. |

## Copyright and notices

* Original script by Nintendo for the game The Legend of Zelda: Breath of the Wild.
  Font by Adrián Jiménez Pascual (dirdam.github.io). The author publishes it under CC BY 4.0.
* Ur-Kittat font by Luke Daley, licensed CC BY-ND 4.0. The source font is provided unchanged. Its metadata also identifies Lucasfilm Ltd.
* Aurebesh AF Canon and Mando AF, by AurekFonts, CC0 1.0: https://creativecommons.org/publicdomain/zero/1.0/
* All OFL notices are provided alongside the respective font. Fairfax HD copyright (c) Kreative Software 2017–2026; Decipher SGA is subsetted from FairfaxHD-NoCJK-NewName.ttf to U+EB40–U+EB59 and given a different font family name. The glyph outlines were not redrawn. Constructium font metadata: Gentium copyright (c) SIL International 2003–2005; Constructium copyright (c) Kreative Software 2008–2026. Preserve the upstream license files when distributing the update.

## Inventory and limitations

Only standalone letters/cores are taught. Numbers, punctuation, combining marks, extended composition and words are excluded in this initial version.

- Ithkuil: 28 core secondary consonantal characters of New Ithkuil, not a complete writing system.
- Medefaidrin: 32 pairs of uppercase/lowercase letters (64 Unicode characters).
- Aurebesh: 34 letters (26 basic letters plus the eight traditional digraph characters CH, AE, EO, KH, NG, OO, SH, TH). The latter are included as elements of the full documented inventory, without claiming that all are commonly used in current canon productions. The original glyph outlines and basic Latin-input mappings are unchanged.
- Mandalorian: 26 basic letter shapes; font is the fan interpretation based on the Visual Dictionary.
- Sith: 26 basic letters in the Ur-Kittât font, not the Legends Sith Kittât script.
- Standard Galactic Alphabet: 26 UCSUR-encoded letters.
- Tengwar: 64 independent mapped letters, including additional forms in the Alcarin chart; the chart lists E035 (Anna Sindarinwa) and E038 (Reversed Formen), which are not present in the downloaded font and were omitted; sa-rince endings and diacritics omitted.
- Cirth: 97 entries designated as CIRTH LETTER in the Constructium mapping; other signs omitted. Some different runes share a romanized value.
- pIqaD: 26 letters, including apostrophe/glottal stop.
- Hylian: 21 distinct glyphs representing 26 Latin letters in the Breath of the Wild version; shared symbols are labeled with both equivalents.

Chakobsa: not included. [David J. Peterson's orthography, pp. 1–3](https://dedalvs.com/work/dune/misc/chakobsa_orthography_v6.pdf) documents a real font and its shaping requirements; an appropriate downloadable font with confirmed redistribution permission was not located. Do not copy glyph outlines from the PDF.

The new fonts have been checked for usable cmap entries and rendered locally; no duplicate rendered shapes with different answers were found within each new alphabet. Browser-specific loading, resemblance between different scripts, and franchise canon variants warrant further testing. No new historical genealogy or visual-confusable relations are asserted in letter-relations.json.
