-- Jutluste parandused: suured algustähed, poolitatud sõnad ja leheküljevahetuse jäägid (sama loend: python/tark_parandused.txt).
-- Muudab juba imporditud tekste; võib korduvalt käivitada. Enne tee andmebaasist varukoopia.
SET NAMES utf8mb4;
START TRANSACTION;

-- 1966/1 TEELEMINEK PALVEGA
UPDATE chapters SET body = REPLACE(body, 'eid puhas- -tada kõi', 'eid puhastada kõi'), updated_at = UTC_TIMESTAMP()
WHERE id = 1 AND document_id = 2 AND LOCATE(BINARY 'eid puhas- -tada kõi', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'oovinud puudujää', 'oovinud puhastama:puhastada puudujää'), updated_at = UTC_TIMESTAMP()
WHERE id = 1 AND document_id = 2 AND LOCATE(BINARY 'oovinud puudujää', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'eid puhas tada kõi', 'eid puhastada kõi'), updated_at = UTC_TIMESTAMP()
WHERE id = 1 AND document_id = 2 AND LOCATE(BINARY 'eid puhas tada kõi', BINARY search_text) > 0;

-- 1966/2 ARMU KALLIS HIND
UPDATE chapters SET body = REPLACE(body, 'ta "täies- -ti arm', 'ta "täiesti arm'), updated_at = UTC_TIMESTAMP()
WHERE id = 2 AND document_id = 2 AND LOCATE(BINARY 'ta "täies- -ti arm', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ada täis:täies tõde', 'ada tõde'), updated_at = UTC_TIMESTAMP()
WHERE id = 2 AND document_id = 2 AND LOCATE(BINARY 'ada täis:täies tõde', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ota täies ti arm', 'ota täiesti arm'), updated_at = UTC_TIMESTAMP()
WHERE id = 2 AND document_id = 2 AND LOCATE(BINARY 'ota täies ti arm', BINARY search_text) > 0;

-- 1966/4 RASKUSTE EES
UPDATE chapters SET body = REPLACE(body, ' on tõeli- -selt hea', ' on tõeliselt hea'), updated_at = UTC_TIMESTAMP()
WHERE id = 4 AND document_id = 2 AND LOCATE(BINARY ' on tõeli- -selt hea', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'see:need:neid:neist:seda:sel:selle:sellega:selleks:sellest:selleta:selt', 'see:need:neid:neist:seda:sel:selle:sellega:selleks:sellest:selleta'), updated_at = UTC_TIMESTAMP()
WHERE id = 4 AND document_id = 2 AND LOCATE(BINARY 'see:need:neid:neist:seda:sel:selle:sellega:selleks:sellest:selleta:selt', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' on tõeli selt hea', ' on tõeliselt hea'), updated_at = UTC_TIMESTAMP()
WHERE id = 4 AND document_id = 2 AND LOCATE(BINARY ' on tõeli selt hea', BINARY search_text) > 0;

-- 1966/5 SUHTUMINE JUMALA KUTSESSE
UPDATE chapters SET body = REPLACE(body, 'ust va- ja.Sii', 'ust vaja.Sii'), updated_at = UTC_TIMESTAMP()
WHERE id = 5 AND document_id = 2 AND LOCATE(BINARY 'ust va- ja.Sii', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'nda ime- -list tõs', 'nda imelist tõs'), updated_at = UTC_TIMESTAMP()
WHERE id = 5 AND document_id = 2 AND LOCATE(BINARY 'nda ime- -list tõs', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'küllakutsu-</em><span class="page-mark" title="Lehekülg 39">39</span> <em>ja kõigepealt', 'küllakutsuja</em> <span class="page-mark" title="Lehekülg 39">39</span> <em>kõigepealt'), updated_at = UTC_TIMESTAMP()
WHERE id = 5 AND document_id = 2 AND LOCATE(BINARY 'küllakutsu-</em><span class="page-mark" title="Lehekülg 39">39</span> <em>ja kõigepealt', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'a:hüüab inimene:', 'a:hüüab imeline:imelist inimene:'), updated_at = UTC_TIMESTAMP()
WHERE id = 5 AND document_id = 2 AND LOCATE(BINARY 'a:hüüab inimene:', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'nda ime list tõs', 'nda imelist tõs'), updated_at = UTC_TIMESTAMP()
WHERE id = 5 AND document_id = 2 AND LOCATE(BINARY 'nda ime list tõs', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ristust va ja siis ol', 'ristust vaja siis ol'), updated_at = UTC_TIMESTAMP()
WHERE id = 5 AND document_id = 2 AND LOCATE(BINARY 'ristust va ja siis ol', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'tas küllakutsu ja kõi', 'tas küllakutsuja kõi'), updated_at = UTC_TIMESTAMP()
WHERE id = 5 AND document_id = 2 AND LOCATE(BINARY 'tas küllakutsu ja kõi', BINARY search_text) > 0;

-- 1966/6 JEESUSE KUTSE JA RIST
UPDATE chapters SET body = REPLACE(body, 'udu sel- ja pöö', 'udu selja pöö'), updated_at = UTC_TIMESTAMP()
WHERE id = 6 AND document_id = 2 AND LOCATE(BINARY 'udu sel- ja pöö', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'a:seista senine:', 'a:seista selg:selja senine:'), updated_at = UTC_TIMESTAMP()
WHERE id = 6 AND document_id = 2 AND LOCATE(BINARY 'a:seista senine:', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'see:need:neid:neile:nende:nendega:seda:sel:selle:sellesse:sellest', 'see:need:neid:neile:nende:nendega:seda:selle:sellesse:sellest'), updated_at = UTC_TIMESTAMP()
WHERE id = 6 AND document_id = 2 AND LOCATE(BINARY 'see:need:neid:neile:nende:nendega:seda:sel:selle:sellesse:sellest', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'udu sel ja pöö', 'udu selja pöö'), updated_at = UTC_TIMESTAMP()
WHERE id = 6 AND document_id = 2 AND LOCATE(BINARY 'udu sel ja pöö', BINARY search_text) > 0;

-- 1966/7 ARMULINE JUMAL
UPDATE chapters SET body = REPLACE(body, ' et sina oled üks armuline Jumal ja halasta- ja, pika meelega ja rikas heldusest ja', ' et sina oled üks armuline Jumal ja halastaja, pika meelega ja rikas heldusest ja'), updated_at = UTC_TIMESTAMP()
WHERE id = 7 AND document_id = 2 AND LOCATE(BINARY ' et sina oled üks armuline Jumal ja halasta- ja, pika meelega ja rikas heldusest ja', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, ' ja halasta- ja, pi', ' ja halastaja, pi'), updated_at = UTC_TIMESTAMP()
WHERE id = 7 AND document_id = 2 AND LOCATE(BINARY ' ja halasta- ja, pi', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'õna sel- -lest kuu', 'õna sellest kuu'), updated_at = UTC_TIMESTAMP()
WHERE id = 7 AND document_id = 2 AND LOCATE(BINARY 'õna sel- -lest kuu', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'halastama:halasta ', ''), updated_at = UTC_TIMESTAMP()
WHERE id = 7 AND document_id = 2 AND LOCATE(BINARY 'halastama:halasta ', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'õna sel lest kuu', 'õna sellest kuu'), updated_at = UTC_TIMESTAMP()
WHERE id = 7 AND document_id = 2 AND LOCATE(BINARY 'õna sel lest kuu', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' et sina oled üks armuline jumal ja halasta ja pika meelega ja rikas heldusest moo', ' et sina oled üks armuline jumal ja halastaja pika meelega ja rikas heldusest moo'), updated_at = UTC_TIMESTAMP()
WHERE id = 7 AND document_id = 2 AND LOCATE(BINARY ' et sina oled üks armuline jumal ja halasta ja pika meelega ja rikas heldusest moo', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' ja halasta ja pik', ' ja halastaja pik'), updated_at = UTC_TIMESTAMP()
WHERE id = 7 AND document_id = 2 AND LOCATE(BINARY ' ja halasta ja pik', BINARY search_text) > 0;

-- 1966/8 TEELAHKMEL
UPDATE chapters SET body = REPLACE(body, 'ese kar- ja, si', 'ese karja, si'), updated_at = UTC_TIMESTAMP()
WHERE id = 8 AND document_id = 2 AND LOCATE(BINARY 'ese kar- ja, si', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'kandsid kartma:k', 'kandsid kari:karja kartma:k'), updated_at = UTC_TIMESTAMP()
WHERE id = 8 AND document_id = 2 AND LOCATE(BINARY 'kandsid kartma:k', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ese kar ja sii', 'ese karja sii'), updated_at = UTC_TIMESTAMP()
WHERE id = 8 AND document_id = 2 AND LOCATE(BINARY 'ese kar ja sii', BINARY search_text) > 0;

-- 1966/9 ISSANDA APOSTLID
UPDATE chapters SET body = REPLACE(body, 'lja lähe- -vad, ne', 'lja lähevad, ne'), updated_at = UTC_TIMESTAMP()
WHERE id = 9 AND document_id = 2 AND LOCATE(BINARY 'lja lähe- -vad, ne', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'tu, ma-ailma ja ', 'tu, maailma ja '), updated_at = UTC_TIMESTAMP()
WHERE id = 9 AND document_id = 2 AND LOCATE(BINARY 'tu, ma-ailma ja ', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'see:need:neid:neile:nende:seda:selle:selleks:sellesse:selleta', 'see:need:neid:nende:seda:selle:selleks:sellesse:selleta'), updated_at = UTC_TIMESTAMP()
WHERE id = 9 AND document_id = 2 AND LOCATE(BINARY 'see:need:neid:neile:nende:seda:selle:selleks:sellesse:selleta', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'minema:lähe:lähevad:läinud:läksid', 'minema:lähevad:läinud:läksid'), updated_at = UTC_TIMESTAMP()
WHERE id = 9 AND document_id = 2 AND LOCATE(BINARY 'minema:lähe:lähevad:läinud:läksid', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'mina:ma:me:meid:meie:meil:meile:meis', 'mina:me:meid:meie:meil:meile:meis'), updated_at = UTC_TIMESTAMP()
WHERE id = 9 AND document_id = 2 AND LOCATE(BINARY 'mina:ma:me:meid:meie:meil:meile:meis', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'atu ma ailma ja ', 'atu maailma ja '), updated_at = UTC_TIMESTAMP()
WHERE id = 9 AND document_id = 2 AND LOCATE(BINARY 'atu ma ailma ja ', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'lja lähe vad nei', 'lja lähevad nei'), updated_at = UTC_TIMESTAMP()
WHERE id = 9 AND document_id = 2 AND LOCATE(BINARY 'lja lähe vad nei', BINARY search_text) > 0;

-- 1966/11 NÄLG SÕNA JÄRELE
UPDATE chapters SET body = REPLACE(body, 'oob näl- ja,nii', 'oob nälja,nii'), updated_at = UTC_TIMESTAMP()
WHERE id = 11 AND document_id = 2 AND LOCATE(BINARY 'oob näl- ja,nii', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ter Amats- ja ütl', 'ter Amatsja ütl'), updated_at = UTC_TIMESTAMP()
WHERE id = 11 AND document_id = 2 AND LOCATE(BINARY 'ter Amats- ja ütl', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ter amats ja ütl', 'ter amatsja ütl'), updated_at = UTC_TIMESTAMP()
WHERE id = 11 AND document_id = 2 AND LOCATE(BINARY 'ter amats ja ütl', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'oob näl ja nii', 'oob nälja nii'), updated_at = UTC_TIMESTAMP()
WHERE id = 11 AND document_id = 2 AND LOCATE(BINARY 'oob näl ja nii', BINARY search_text) > 0;

-- 1966/12 EVANGEELIUMI JÕUD
UPDATE chapters SET body = REPLACE(body, 'att tõuka-s nee', 'att tõukas nee'), updated_at = UTC_TIMESTAMP()
WHERE id = 12 AND document_id = 2 AND LOCATE(BINARY 'att tõuka-s nee', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'tõukama:tõuka:tõukab', 'tõukama:tõukab:tõukas'), updated_at = UTC_TIMESTAMP()
WHERE id = 12 AND document_id = 2 AND LOCATE(BINARY 'tõukama:tõuka:tõukab', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'att tõuka s nee', 'att tõukas nee'), updated_at = UTC_TIMESTAMP()
WHERE id = 12 AND document_id = 2 AND LOCATE(BINARY 'att tõuka s nee', BINARY search_text) > 0;

-- 1966/14 JUMALA TASUTA AND
UPDATE chapters SET body = REPLACE(body, 'sid vä/l- ja ini', 'sid välja ini'), updated_at = UTC_TIMESTAMP()
WHERE id = 14 AND document_id = 2 AND LOCATE(BINARY 'sid vä/l- ja ini', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'nni kuuluta- ja.Iga', 'nni kuulutaja.Iga'), updated_at = UTC_TIMESTAMP()
WHERE id = 14 AND document_id = 2 AND LOCATE(BINARY 'nni kuuluta- ja.Iga', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'oma läkita- ja vas', 'oma läkitaja vas'), updated_at = UTC_TIMESTAMP()
WHERE id = 14 AND document_id = 2 AND LOCATE(BINARY 'oma läkita- ja vas', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'i, "töötegi- ja on ', 'i, "töötegija on '), updated_at = UTC_TIMESTAMP()
WHERE id = 14 AND document_id = 2 AND LOCATE(BINARY 'i, "töötegi- ja on ', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' kuuld:kuuluta', ''), updated_at = UTC_TIMESTAMP()
WHERE id = 14 AND document_id = 2 AND LOCATE(BINARY ' kuuld:kuuluta', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'õsi töötegi ja on ', 'õsi töötegija on '), updated_at = UTC_TIMESTAMP()
WHERE id = 14 AND document_id = 2 AND LOCATE(BINARY 'õsi töötegi ja on ', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'oma läkita ja vas', 'oma läkitaja vas'), updated_at = UTC_TIMESTAMP()
WHERE id = 14 AND document_id = 2 AND LOCATE(BINARY 'oma läkita ja vas', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'nni kuuluta ja iga', 'nni kuulutaja iga'), updated_at = UTC_TIMESTAMP()
WHERE id = 14 AND document_id = 2 AND LOCATE(BINARY 'nni kuuluta ja iga', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'sid vä l ja ini', 'sid välja ini'), updated_at = UTC_TIMESTAMP()
WHERE id = 14 AND document_id = 2 AND LOCATE(BINARY 'sid vä l ja ini', BINARY search_text) > 0;

-- 1966/15 IGAVESE ELU OTSIJA
UPDATE chapters SET body = REPLACE(body, 'egi käsutund- ja ast', 'egi käsutundja ast'), updated_at = UTC_TIMESTAMP()
WHERE id = 15 AND document_id = 2 AND LOCATE(BINARY 'egi käsutund- ja ast', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'egi käsutund ja ast', 'egi käsutundja ast'), updated_at = UTC_TIMESTAMP()
WHERE id = 15 AND document_id = 2 AND LOCATE(BINARY 'egi käsutund ja ast', BINARY search_text) > 0;

-- 1966/17 TÄISVÄÄRTUSLIK EVANGEELIUM
UPDATE chapters SET body = REPLACE(body, CHAR(13 USING utf8mb4), '')
WHERE id = 17 AND document_id = 2 AND LOCATE(CHAR(13 USING utf8mb4), body) > 0;
UPDATE chapters SET body = REPLACE(body, 'vahemees', 'Vahemees'), updated_at = UTC_TIMESTAMP()
WHERE id = 17 AND document_id = 2 AND LOCATE(BINARY 'vahemees', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ust. Ja ta-l oleks õ', 'ust. Ja tal oleks õ'), updated_at = UTC_TIMESTAMP()
WHERE id = 17 AND document_id = 2 AND LOCATE(BINARY 'ust. Ja ta-l oleks õ', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'nam Jumala-st eem', 'nam Jumalast eem'), updated_at = UTC_TIMESTAMP()
WHERE id = 17 AND document_id = 2 AND LOCATE(BINARY 'nam Jumala-st eem', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, CONCAT('vastu <span class="page-mark" title="Lehekülg 144">144</span> -1441-</p>', CHAR(10 USING utf8mb4), '<p><em>Täisvaärtuslik evangeelium</em></p>', CHAR(10 USING utf8mb4), '<p>elu hinnaga'), 'vastu <span class="page-mark" title="Lehekülg 144">144</span> elu hinnaga'), updated_at = UTC_TIMESTAMP()
WHERE id = 17 AND document_id = 2 AND LOCATE(BINARY CONCAT('vastu <span class="page-mark" title="Lehekülg 144">144</span> -1441-</p>', CHAR(10 USING utf8mb4), '<p><em>Täisvaärtuslik evangeelium</em></p>', CHAR(10 USING utf8mb4), '<p>elu hinnaga'), BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'nam jumala st eem', 'nam jumalast eem'), updated_at = UTC_TIMESTAMP()
WHERE id = 17 AND document_id = 2 AND LOCATE(BINARY 'nam jumala st eem', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'dust ja ta l oleks õ', 'dust ja tal oleks õ'), updated_at = UTC_TIMESTAMP()
WHERE id = 17 AND document_id = 2 AND LOCATE(BINARY 'dust ja ta l oleks õ', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, '1441 täisvaärtuslik evangeelium ', ''), updated_at = UTC_TIMESTAMP()
WHERE id = 17 AND document_id = 2 AND LOCATE(BINARY '1441 täisvaärtuslik evangeelium ', BINARY search_text) > 0;

-- 1966/21 "KES USUB MEIE KUULUTUST?"
UPDATE chapters SET body = REPLACE(body, 'st, nii na-gu evangee', 'st, nii nagu evangee'), updated_at = UTC_TIMESTAMP()
WHERE id = 21 AND document_id = 2 AND LOCATE(BINARY 'st, nii na-gu evangee', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ast nii na gu evangee', 'ast nii nagu evangee'), updated_at = UTC_TIMESTAMP()
WHERE id = 21 AND document_id = 2 AND LOCATE(BINARY 'ast nii na gu evangee', BINARY search_text) > 0;

-- 1966/22 PÄÄS ISA JUURDE
UPDATE chapters SET body = REPLACE(body, 'äs-<span class="page-mark" title="Lehekülg 186">186</span> ja valminud', 'äsja <span class="page-mark" title="Lehekülg 186">186</span> valminud'), updated_at = UTC_TIMESTAMP()
WHERE id = 22 AND document_id = 2 AND LOCATE(BINARY 'äs-<span class="page-mark" title="Lehekülg 186">186</span> ja valminud', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ik nagu äs ja valminu', 'ik nagu äsja valminu'), updated_at = UTC_TIMESTAMP()
WHERE id = 22 AND document_id = 2 AND LOCATE(BINARY 'ik nagu äs ja valminu', BINARY search_text) > 0;

-- 1966/23 IISRAELI KARJANE
UPDATE chapters SET body = REPLACE(body, 'võib ta olla looja', 'võib ta olla Looja'), updated_at = UTC_TIMESTAMP()
WHERE id = 23 AND document_id = 2 AND LOCATE(BINARY 'võib ta olla looja', BINARY body) > 0;

-- 1966/24 KOGUDUSE AU
UPDATE chapters SET body = REPLACE(body, 'imetlema issanda koguduse', 'imetlema Issanda koguduse'), updated_at = UTC_TIMESTAMP()
WHERE id = 24 AND document_id = 2 AND LOCATE(BINARY 'imetlema issanda koguduse', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'dis tal- -le aad', 'dis talle aad'), updated_at = UTC_TIMESTAMP()
WHERE id = 24 AND document_id = 2 AND LOCATE(BINARY 'dis tal- -le aad', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ääb ühendusse- ja osa', 'ääb ühendusse ja osa'), updated_at = UTC_TIMESTAMP()
WHERE id = 24 AND document_id = 2 AND LOCATE(BINARY 'ääb ühendusse- ja osa', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'tema:nad:neid:neile:neist:ta:tal:teda', 'tema:nad:neid:neile:neist:ta:talle:teda'), updated_at = UTC_TIMESTAMP()
WHERE id = 24 AND document_id = 2 AND LOCATE(BINARY 'tema:nad:neid:neile:neist:ta:tal:teda', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'dis tal le aad', 'dis talle aad'), updated_at = UTC_TIMESTAMP()
WHERE id = 24 AND document_id = 2 AND LOCATE(BINARY 'dis tal le aad', BINARY search_text) > 0;

-- 1966/26 KAHE MEHE ERINEVAD KOHUSTUSED
UPDATE chapters SET body = REPLACE(body, CHAR(13 USING utf8mb4), '')
WHERE id = 26 AND document_id = 2 AND LOCATE(CHAR(13 USING utf8mb4), body) > 0;
UPDATE chapters SET body = REPLACE(body, 'on vahemehe amet', 'on Vahemehe amet'), updated_at = UTC_TIMESTAMP()
WHERE id = 26 AND document_id = 2 AND LOCATE(BINARY 'on vahemehe amet', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'Ta on vahemees Jumala', 'Ta on Vahemees Jumala'), updated_at = UTC_TIMESTAMP()
WHERE id = 26 AND document_id = 2 AND LOCATE(BINARY 'Ta on vahemees Jumala', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, CONCAT('tunnistamine <span class="page-mark" title="Lehekülg 219">219</span> -213<span class="unsure" title="Ebakindel sõna">[?]</span>-</p>', CHAR(10 USING utf8mb4), '<p><em>Kahe mehe erinevad kohustused</em></p>', CHAR(10 USING utf8mb4), '<p>ei olnud'), 'tunnistamine <span class="page-mark" title="Lehekülg 219">219</span> ei olnud'), updated_at = UTC_TIMESTAMP()
WHERE id = 26 AND document_id = 2 AND LOCATE(BINARY CONCAT('tunnistamine <span class="page-mark" title="Lehekülg 219">219</span> -213<span class="unsure" title="Ebakindel sõna">[?]</span>-</p>', CHAR(10 USING utf8mb4), '<p><em>Kahe mehe erinevad kohustused</em></p>', CHAR(10 USING utf8mb4), '<p>ei olnud'), BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' 213 kahe mehe erinevad kohustused', ''), updated_at = UTC_TIMESTAMP()
WHERE id = 26 AND document_id = 2 AND LOCATE(BINARY ' 213 kahe mehe erinevad kohustused', BINARY search_text) > 0;

-- 1966/29 LIHA TEOD JA VAIMU VILI
UPDATE chapters SET body = REPLACE(body, 'imu vil- ja. <e', 'imu vilja. <e'), updated_at = UTC_TIMESTAMP()
WHERE id = 29 AND document_id = 2 AND LOCATE(BINARY 'imu vil- ja. <e', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'imu vil ja vai', 'imu vilja vai'), updated_at = UTC_TIMESTAMP()
WHERE id = 29 AND document_id = 2 AND LOCATE(BINARY 'imu vil ja vai', BINARY search_text) > 0;

-- 1966/30 VAESTE RIKKUS
UPDATE chapters SET body = REPLACE(body, 'e, mida na-d kaasa v', 'e, mida nad kaasa v'), updated_at = UTC_TIMESTAMP()
WHERE id = 30 AND document_id = 2 AND LOCATE(BINARY 'e, mida na-d kaasa v', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'le mida na d kaasa v', 'le mida nad kaasa v'), updated_at = UTC_TIMESTAMP()
WHERE id = 30 AND document_id = 2 AND LOCATE(BINARY 'le mida na d kaasa v', BINARY search_text) > 0;

-- 1966/33 ÜKS VAIM ISSANDAGA
UPDATE chapters SET body = REPLACE(body, ',on va- ja kõr', ',on vaja kõr'), updated_at = UTC_TIMESTAMP()
WHERE id = 33 AND document_id = 2 AND LOCATE(BINARY ',on va- ja kõr', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, ' ja Pa-ulus and', ' ja Paulus and'), updated_at = UTC_TIMESTAMP()
WHERE id = 33 AND document_id = 2 AND LOCATE(BINARY ' ja Pa-ulus and', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'atu ulg:ulus usk:', 'atu usk:'), updated_at = UTC_TIMESTAMP()
WHERE id = 33 AND document_id = 2 AND LOCATE(BINARY 'atu ulg:ulus usk:', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ündi on va ja kõrvald', 'ündi on vaja kõrvald'), updated_at = UTC_TIMESTAMP()
WHERE id = 33 AND document_id = 2 AND LOCATE(BINARY 'ündi on va ja kõrvald', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' ja pa ulus and', ' ja paulus and'), updated_at = UTC_TIMESTAMP()
WHERE id = 33 AND document_id = 2 AND LOCATE(BINARY ' ja pa ulus and', BINARY search_text) > 0;

-- 1966/34 "SINU POOLE..."
UPDATE chapters SET body = REPLACE(body, 'ult palveta- ja tun', 'ult palvetaja tun'), updated_at = UTC_TIMESTAMP()
WHERE id = 34 AND document_id = 2 AND LOCATE(BINARY 'ult palveta- ja tun', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ult palveta ja tun', 'ult palvetaja tun'), updated_at = UTC_TIMESTAMP()
WHERE id = 34 AND document_id = 2 AND LOCATE(BINARY 'ult palveta ja tun', BINARY search_text) > 0;

-- 1966/35 VEATU ELU MAAILMAS
UPDATE chapters SET body = REPLACE(body, 'kse väl- ja.Kee', 'kse välja.Kee'), updated_at = UTC_TIMESTAMP()
WHERE id = 35 AND document_id = 2 AND LOCATE(BINARY 'kse väl- ja.Kee', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'kse väl ja kee', 'kse välja kee'), updated_at = UTC_TIMESTAMP()
WHERE id = 35 AND document_id = 2 AND LOCATE(BINARY 'kse väl ja kee', BINARY search_text) > 0;

-- 1966/36 UNUSTATUD, KUID ANDEKS ANDMATA
UPDATE chapters SET body = REPLACE(body, ' on ma-ailmas amm', ' on maailmas amm'), updated_at = UTC_TIMESTAMP()
WHERE id = 36 AND document_id = 2 AND LOCATE(BINARY ' on ma-ailmas amm', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'hel Juma-l mei', 'hel Jumal mei'), updated_at = UTC_TIMESTAMP()
WHERE id = 36 AND document_id = 2 AND LOCATE(BINARY 'hel Juma-l mei', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'hel juma l mei', 'hel jumal mei'), updated_at = UTC_TIMESTAMP()
WHERE id = 36 AND document_id = 2 AND LOCATE(BINARY 'hel juma l mei', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' on ma ailmas amm', ' on maailmas amm'), updated_at = UTC_TIMESTAMP()
WHERE id = 36 AND document_id = 2 AND LOCATE(BINARY ' on ma ailmas amm', BINARY search_text) > 0;

-- 1966/37 UUS OTSUS
UPDATE chapters SET body = REPLACE(body, 'ata kur- ja. Te', 'ata kurja. Te'), updated_at = UTC_TIMESTAMP()
WHERE id = 37 AND document_id = 2 AND LOCATE(BINARY 'ata kur- ja. Te', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ata kur ja tee', 'ata kurja tee'), updated_at = UTC_TIMESTAMP()
WHERE id = 37 AND document_id = 2 AND LOCATE(BINARY 'ata kur ja tee', BINARY search_text) > 0;

-- 1966/38 KRISTUSE KUTSE
UPDATE chapters SET body = REPLACE(body, 'meie põlvkonna päästja', 'meie põlvkonna Päästja'), updated_at = UTC_TIMESTAMP()
WHERE id = 38 AND document_id = 2 AND LOCATE(BINARY 'meie põlvkonna päästja', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'või allkir- ja and', 'või allkirja and'), updated_at = UTC_TIMESTAMP()
WHERE id = 38 AND document_id = 2 AND LOCATE(BINARY 'või allkir- ja and', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ust austava-d.Pal', 'ust austavad.Pal'), updated_at = UTC_TIMESTAMP()
WHERE id = 38 AND document_id = 2 AND LOCATE(BINARY 'ust austava-d.Pal', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'a väike pa-tt. Keegi ', 'a väike patt. Keegi '), updated_at = UTC_TIMESTAMP()
WHERE id = 38 AND document_id = 2 AND LOCATE(BINARY 'a väike pa-tt. Keegi ', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'uma:asus auväärn', 'uma:asus austama:austavad auväärn'), updated_at = UTC_TIMESTAMP()
WHERE id = 38 AND document_id = 2 AND LOCATE(BINARY 'uma:asus auväärn', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ':alanud andekspa', ':alanud allkiri:allkirja andekspa'), updated_at = UTC_TIMESTAMP()
WHERE id = 38 AND document_id = 2 AND LOCATE(BINARY ':alanud andekspa', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'a väike pa tt keegi v', 'a väike patt keegi v'), updated_at = UTC_TIMESTAMP()
WHERE id = 38 AND document_id = 2 AND LOCATE(BINARY 'a väike pa tt keegi v', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ust austava d pal', 'ust austavad pal'), updated_at = UTC_TIMESTAMP()
WHERE id = 38 AND document_id = 2 AND LOCATE(BINARY 'ust austava d pal', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'või allkir ja and', 'või allkirja and'), updated_at = UTC_TIMESTAMP()
WHERE id = 38 AND document_id = 2 AND LOCATE(BINARY 'või allkir ja and', BINARY search_text) > 0;

-- 1966/39 USU TÄHTSUS
UPDATE chapters SET body = REPLACE(body, 'nur-</em> <em>ja', 'nurja'), updated_at = UTC_TIMESTAMP()
WHERE id = 39 AND document_id = 2 AND LOCATE(BINARY 'nur-</em> <em>ja', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ala va-stu. Se', 'ala vastu. Se'), updated_at = UTC_TIMESTAMP()
WHERE id = 39 AND document_id = 2 AND LOCATE(BINARY 'ala va-stu. Se', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ala va stu see', 'ala vastu see'), updated_at = UTC_TIMESTAMP()
WHERE id = 39 AND document_id = 2 AND LOCATE(BINARY 'ala va stu see', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'das nur ja aja', 'das nurja aja'), updated_at = UTC_TIMESTAMP()
WHERE id = 39 AND document_id = 2 AND LOCATE(BINARY 'das nur ja aja', BINARY search_text) > 0;

-- 1966/40 UUED SÜGAVUSED
UPDATE chapters SET body = REPLACE(body, CHAR(13 USING utf8mb4), '')
WHERE id = 40 AND document_id = 2 AND LOCATE(CHAR(13 USING utf8mb4), body) > 0;
UPDATE chapters SET body = REPLACE(body, CONCAT('mida <span class="page-mark" title="Lehekülg 329">329</span> -329<span class="unsure" title="Ebakindel sõna">[?]</span>-</p>', CHAR(10 USING utf8mb4), '<p>Uued sügavused</p>', CHAR(10 USING utf8mb4), '<p>ta teenib'), 'mida <span class="page-mark" title="Lehekülg 329">329</span> ta teenib'), updated_at = UTC_TIMESTAMP()
WHERE id = 40 AND document_id = 2 AND LOCATE(BINARY CONCAT('mida <span class="page-mark" title="Lehekülg 329">329</span> -329<span class="unsure" title="Ebakindel sõna">[?]</span>-</p>', CHAR(10 USING utf8mb4), '<p>Uued sügavused</p>', CHAR(10 USING utf8mb4), '<p>ta teenib'), BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'uus:uue:uued:uueks:uuele:uuest:uut:uutele', 'uus:uue:uueks:uuele:uuest:uut:uutele'), updated_at = UTC_TIMESTAMP()
WHERE id = 40 AND document_id = 2 AND LOCATE(BINARY 'uus:uue:uued:uueks:uuele:uuest:uut:uutele', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' 329 uued sügavused', ''), updated_at = UTC_TIMESTAMP()
WHERE id = 40 AND document_id = 2 AND LOCATE(BINARY ' 329 uued sügavused', BINARY search_text) > 0;

-- 1966/41 "MUUTUGE TEISEKS"
UPDATE chapters SET body = REPLACE(body, 'Jesa-</em> <em>ja', 'Jesaja'), updated_at = UTC_TIMESTAMP()
WHERE id = 41 AND document_id = 2 AND LOCATE(BINARY 'Jesa-</em> <em>ja', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'vet jesa ja et ', 'vet jesaja et '), updated_at = UTC_TIMESTAMP()
WHERE id = 41 AND document_id = 2 AND LOCATE(BINARY 'vet jesa ja et ', BINARY search_text) > 0;

-- 1966/43 AABRAHAM VALMISTAB ISSANDA TEED
UPDATE chapters SET body = REPLACE(body, ' et väl- ja jõu', ' et välja jõu'), updated_at = UTC_TIMESTAMP()
WHERE id = 43 AND document_id = 2 AND LOCATE(BINARY ' et väl- ja jõu', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'nde kutsu- ja ei ', 'nde kutsuja ei '), updated_at = UTC_TIMESTAMP()
WHERE id = 43 AND document_id = 2 AND LOCATE(BINARY 'nde kutsu- ja ei ', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'sed hakkava-d var', 'sed hakkavad var'), updated_at = UTC_TIMESTAMP()
WHERE id = 43 AND document_id = 2 AND LOCATE(BINARY 'sed hakkava-d var', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'see:need:neid:neil:nende:seda:selle:sellega:selleks:selles:sellest', 'see:need:neid:neil:seda:selle:sellega:selleks:selles:sellest'), updated_at = UTC_TIMESTAMP()
WHERE id = 43 AND document_id = 2 AND LOCATE(BINARY 'see:need:neid:neil:nende:seda:selle:sellega:selleks:selles:sellest', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'kutsuma:kutsu:kutsus', 'kutsuma:kutsus'), updated_at = UTC_TIMESTAMP()
WHERE id = 43 AND document_id = 2 AND LOCATE(BINARY 'kutsuma:kutsu:kutsus', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ':endise halb:hal', ':endise hakkama:hakkavad halb:hal'), updated_at = UTC_TIMESTAMP()
WHERE id = 43 AND document_id = 2 AND LOCATE(BINARY ':endise halb:hal', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'sed hakkava d var', 'sed hakkavad var'), updated_at = UTC_TIMESTAMP()
WHERE id = 43 AND document_id = 2 AND LOCATE(BINARY 'sed hakkava d var', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'nde kutsu ja ei ', 'nde kutsuja ei '), updated_at = UTC_TIMESTAMP()
WHERE id = 43 AND document_id = 2 AND LOCATE(BINARY 'nde kutsu ja ei ', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' et väl ja jõu', ' et välja jõu'), updated_at = UTC_TIMESTAMP()
WHERE id = 43 AND document_id = 2 AND LOCATE(BINARY ' et väl ja jõu', BINARY search_text) > 0;

-- 1966/44 "LÄKI NÜÜD PETLEMMASSE"
UPDATE chapters SET body = REPLACE(body, 'Jumal andis päästja', 'Jumal andis Päästja'), updated_at = UTC_TIMESTAMP()
WHERE id = 44 AND document_id = 2 AND LOCATE(BINARY 'Jumal andis päästja', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'num Pääst- ja sün', 'num Päästja sün'), updated_at = UTC_TIMESTAMP()
WHERE id = 44 AND document_id = 2 AND LOCATE(BINARY 'num Pääst- ja sün', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'õmu otsi- ja. Mi', 'õmu otsija. Mi'), updated_at = UTC_TIMESTAMP()
WHERE id = 44 AND document_id = 2 AND LOCATE(BINARY 'õmu otsi- ja. Mi', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'õmu otsi ja mid', 'õmu otsija mid'), updated_at = UTC_TIMESTAMP()
WHERE id = 44 AND document_id = 2 AND LOCATE(BINARY 'õmu otsi ja mid', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'num pääst ja sün', 'num päästja sün'), updated_at = UTC_TIMESTAMP()
WHERE id = 44 AND document_id = 2 AND LOCATE(BINARY 'num pääst ja sün', BINARY search_text) > 0;

-- 1967/2 TESSALOONIKLASTE PÖÖRDUMINE
UPDATE chapters SET body = REPLACE(body, 'elt alga-s pro', 'elt algas pro'), updated_at = UTC_TIMESTAMP()
WHERE id = 47 AND document_id = 3 AND LOCATE(BINARY 'elt alga-s pro', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'algama:alga:algab', 'algama:algab:algas'), updated_at = UTC_TIMESTAMP()
WHERE id = 47 AND document_id = 3 AND LOCATE(BINARY 'algama:alga:algab', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'elt alga s pro', 'elt algas pro'), updated_at = UTC_TIMESTAMP()
WHERE id = 47 AND document_id = 3 AND LOCATE(BINARY 'elt alga s pro', BINARY search_text) > 0;

-- 1967/5 RÕHUTUD PILLIROOG
UPDATE chapters SET body = REPLACE(body, CHAR(13 USING utf8mb4), '')
WHERE id = 50 AND document_id = 3 AND LOCATE(CHAR(13 USING utf8mb4), body) > 0;
UPDATE chapters SET body = REPLACE(body, CONCAT('kasvataja <span class="page-mark" title="Lehekülg 46">46</span> - 46 <span class="unsure" title="Ebakindel sõna">[?]</span> -</p>', CHAR(10 USING utf8mb4), '<p>Rõhutud pilliroog</p>', CHAR(10 USING utf8mb4), '<p>pole hoolitsenud'), 'kasvataja <span class="page-mark" title="Lehekülg 46">46</span> pole hoolitsenud'), updated_at = UTC_TIMESTAMP()
WHERE id = 50 AND document_id = 3 AND LOCATE(BINARY CONCAT('kasvataja <span class="page-mark" title="Lehekülg 46">46</span> - 46 <span class="unsure" title="Ebakindel sõna">[?]</span> -</p>', CHAR(10 USING utf8mb4), '<p>Rõhutud pilliroog</p>', CHAR(10 USING utf8mb4), '<p>pole hoolitsenud'), BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, '46 rõhutud pilliroog ', ''), updated_at = UTC_TIMESTAMP()
WHERE id = 50 AND document_id = 3 AND LOCATE(BINARY '46 rõhutud pilliroog ', BINARY search_text) > 0;

-- 1967/6 SAMMHAAVAL
UPDATE chapters SET body = REPLACE(body, ' ma kur- ja..."', ' ma kurja..."'), updated_at = UTC_TIMESTAMP()
WHERE id = 51 AND document_id = 3 AND LOCATE(BINARY ' ma kur- ja..."', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ujutlen kurtma:k', 'ujutlen kuri:kurja kurtma:k'), updated_at = UTC_TIMESTAMP()
WHERE id = 51 AND document_id = 3 AND LOCATE(BINARY 'ujutlen kurtma:k', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' ma kur ja ps ', ' ma kurja ps '), updated_at = UTC_TIMESTAMP()
WHERE id = 51 AND document_id = 3 AND LOCATE(BINARY ' ma kur ja ps ', BINARY search_text) > 0;

-- 1967/7 JEESUS ON TEEL
UPDATE chapters SET body = REPLACE(body, 'ole va- ja kau', 'ole vaja kau'), updated_at = UTC_TIMESTAMP()
WHERE id = 52 AND document_id = 3 AND LOCATE(BINARY 'ole va- ja kau', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' ei ole va ja kaugelt', ' ei ole vaja kaugelt'), updated_at = UTC_TIMESTAMP()
WHERE id = 52 AND document_id = 3 AND LOCATE(BINARY ' ei ole va ja kaugelt', BINARY search_text) > 0;

-- 1967/8 "SEE ON LÕPETATUD"
UPDATE chapters SET body = REPLACE(body, 'millal jeesus ei kõnele', 'millal Jeesus ei kõnele'), updated_at = UTC_TIMESTAMP()
WHERE id = 53 AND document_id = 3 AND LOCATE(BINARY 'millal jeesus ei kõnele', BINARY body) > 0;

-- 1967/9 NAISTE EESKUJULIK USK
UPDATE chapters SET body = REPLACE(body, CHAR(13 USING utf8mb4), '')
WHERE id = 54 AND document_id = 3 AND LOCATE(CHAR(13 USING utf8mb4), body) > 0;
UPDATE chapters SET body = REPLACE(body, 'egi vasta-ta,kui', 'egi vastata,kui'), updated_at = UTC_TIMESTAMP()
WHERE id = 54 AND document_id = 3 AND LOCATE(BINARY 'egi vasta-ta,kui', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, CONCAT('ilm-<span class="page-mark" title="Lehekülg 78">78</span> - 78 <span class="unsure" title="Ebakindel sõna">[?]</span> -</p>', CHAR(10 USING utf8mb4), '<p><em>Naiste eeskujulik usk</em></p>', CHAR(10 USING utf8mb4), '<p>selt juba'), 'ilmselt <span class="page-mark" title="Lehekülg 78">78</span> juba'), updated_at = UTC_TIMESTAMP()
WHERE id = 54 AND document_id = 3 AND LOCATE(BINARY CONCAT('ilm-<span class="page-mark" title="Lehekülg 78">78</span> - 78 <span class="unsure" title="Ebakindel sõna">[?]</span> -</p>', CHAR(10 USING utf8mb4), '<p><em>Naiste eeskujulik usk</em></p>', CHAR(10 USING utf8mb4), '<p>selt juba'), BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'vastama:vasta:vastata', 'vastama:vastata'), updated_at = UTC_TIMESTAMP()
WHERE id = 54 AND document_id = 3 AND LOCATE(BINARY 'vastama:vasta:vastata', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'see:need:needki:neid:neile:neist:nende:seda:selle:sellega:selleks:sellele:selles:sellest:selleta:selt', 'see:need:needki:neid:neist:nende:seda:selle:sellega:selleks:sellele:selles:sellest:selleta:selt'), updated_at = UTC_TIMESTAMP()
WHERE id = 54 AND document_id = 3 AND LOCATE(BINARY 'see:need:needki:neid:neile:neist:nende:seda:selle:sellega:selleks:sellele:selles:sellest:selleta:selt', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'egi vasta ta kui', 'egi vastata kui'), updated_at = UTC_TIMESTAMP()
WHERE id = 54 AND document_id = 3 AND LOCATE(BINARY 'egi vasta ta kui', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'see:need:needki:neid:neist:nende:seda:selle:sellega:selleks:sellele:selles:sellest:selleta:selt', 'see:need:needki:neid:neist:nende:seda:selle:sellega:selleks:sellele:selles:sellest:selleta'), updated_at = UTC_TIMESTAMP()
WHERE id = 54 AND document_id = 3 AND LOCATE(BINARY 'see:need:needki:neid:neist:nende:seda:selle:sellega:selleks:sellele:selles:sellest:selleta:selt', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ilm 78 naiste eeskujulik usk selt', 'ilmselt'), updated_at = UTC_TIMESTAMP()
WHERE id = 54 AND document_id = 3 AND LOCATE(BINARY 'ilm 78 naiste eeskujulik usk selt', BINARY search_text) > 0;

-- 1967/11 USKUMINE TULEMUSTEGA
UPDATE chapters SET body = REPLACE(body, CHAR(13 USING utf8mb4), '')
WHERE id = 56 AND document_id = 3 AND LOCATE(CHAR(13 USING utf8mb4), body) > 0;
UPDATE chapters SET body = REPLACE(body, CONCAT('kohtame <span class="page-mark" title="Lehekülg 97">97</span> - 91 <span class="unsure" title="Ebakindel sõna">[?]</span> -</p>', CHAR(10 USING utf8mb4), '<p><em>Uskumine tulemustega</em></p>', CHAR(10 USING utf8mb4), '<p>oma'), 'kohtame <span class="page-mark" title="Lehekülg 97">97</span> oma'), updated_at = UTC_TIMESTAMP()
WHERE id = 56 AND document_id = 3 AND LOCATE(BINARY CONCAT('kohtame <span class="page-mark" title="Lehekülg 97">97</span> - 91 <span class="unsure" title="Ebakindel sõna">[?]</span> -</p>', CHAR(10 USING utf8mb4), '<p><em>Uskumine tulemustega</em></p>', CHAR(10 USING utf8mb4), '<p>oma'), BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' 91 uskumine tulemustega', ''), updated_at = UTC_TIMESTAMP()
WHERE id = 56 AND document_id = 3 AND LOCATE(BINARY ' 91 uskumine tulemustega', BINARY search_text) > 0;

-- 1967/12 VAIMU PÕLD JA LIHA PÕLD
UPDATE chapters SET body = REPLACE(body, 'use kir- ja 5. ', 'use kirja 5. '), updated_at = UTC_TIMESTAMP()
WHERE id = 57 AND document_id = 3 AND LOCATE(BINARY 'use kir- ja 5. ', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, ' ja 100- kordselt. Ka', ' ja 100-kordselt. Ka'), updated_at = UTC_TIMESTAMP()
WHERE id = 57 AND document_id = 3 AND LOCATE(BINARY ' ja 100- kordselt. Ka', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'dkonnad kitsas:k', 'dkonnad kiri:kirja kitsas:k'), updated_at = UTC_TIMESTAMP()
WHERE id = 57 AND document_id = 3 AND LOCATE(BINARY 'dkonnad kitsas:k', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'use kir ja 5 p', 'use kirja 5 p'), updated_at = UTC_TIMESTAMP()
WHERE id = 57 AND document_id = 3 AND LOCATE(BINARY 'use kir ja 5 p', BINARY search_text) > 0;

-- 1967/13 LIIKUMINE KAANANI POOLE
UPDATE chapters SET body = REPLACE(body, 'inu saat- ja, is', 'inu saatja, is'), updated_at = UTC_TIMESTAMP()
WHERE id = 58 AND document_id = 3 AND LOCATE(BINARY 'inu saat- ja, is', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'inu saat ja ise', 'inu saatja ise'), updated_at = UTC_TIMESTAMP()
WHERE id = 58 AND document_id = 3 AND LOCATE(BINARY 'inu saat ja ise', BINARY search_text) > 0;

-- 1967/14 OLGE KUULEKAD OMA JUHATAJAILE
UPDATE chapters SET body = REPLACE(body, ' Issand e-i ole jät', ' Issand ei ole jät'), updated_at = UTC_TIMESTAMP()
WHERE id = 59 AND document_id = 3 AND LOCATE(BINARY ' Issand e-i ole jät', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' issand e i ole jät', ' issand ei ole jät'), updated_at = UTC_TIMESTAMP()
WHERE id = 59 AND document_id = 3 AND LOCATE(BINARY ' issand e i ole jät', BINARY search_text) > 0;

-- 1967/15 KAS ON RASKE OLLA USKLIK?
UPDATE chapters SET body = REPLACE(body, CHAR(13 USING utf8mb4), '')
WHERE id = 60 AND document_id = 3 AND LOCATE(CHAR(13 USING utf8mb4), body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ka nõrkusest päästjaks', 'ka nõrkusest Päästjaks'), updated_at = UTC_TIMESTAMP()
WHERE id = 60 AND document_id = 3 AND LOCATE(BINARY 'ka nõrkusest päästjaks', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, ' on va- ja aeg', ' on vaja aeg'), updated_at = UTC_TIMESTAMP()
WHERE id = 60 AND document_id = 3 AND LOCATE(BINARY ' on va- ja aeg', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, CONCAT('<span class="page-mark" title="Lehekülg 137">137</span> - 137<span class="unsure" title="Ebakindel sõna">[?]</span> -</p>', CHAR(10 USING utf8mb4), '<p><em>Kas on raske olla usklik?</em></p>', CHAR(10 USING utf8mb4), '<p>Selle järele'), '<span class="page-mark" title="Lehekülg 137">137</span> Selle järele'), updated_at = UTC_TIMESTAMP()
WHERE id = 60 AND document_id = 3 AND LOCATE(BINARY CONCAT('<span class="page-mark" title="Lehekülg 137">137</span> - 137<span class="unsure" title="Ebakindel sõna">[?]</span> -</p>', CHAR(10 USING utf8mb4), '<p><em>Kas on raske olla usklik?</em></p>', CHAR(10 USING utf8mb4), '<p>Selle järele'), BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'rast on va ja aegajal', 'rast on vaja aegajal'), updated_at = UTC_TIMESTAMP()
WHERE id = 60 AND document_id = 3 AND LOCATE(BINARY 'rast on va ja aegajal', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, '137 kas on raske olla usklik ', ''), updated_at = UTC_TIMESTAMP()
WHERE id = 60 AND document_id = 3 AND LOCATE(BINARY '137 kas on raske olla usklik ', BINARY search_text) > 0;

-- 1967/16 VASKMADU
UPDATE chapters SET body = REPLACE(body, 'tõepoolest jumalat rohkem', 'tõepoolest Jumalat rohkem'), updated_at = UTC_TIMESTAMP()
WHERE id = 61 AND document_id = 3 AND LOCATE(BINARY 'tõepoolest jumalat rohkem', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ste näh- -tuste juu', 'ste nähtuste juu'), updated_at = UTC_TIMESTAMP()
WHERE id = 61 AND document_id = 3 AND LOCATE(BINARY 'ste näh- -tuste juu', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ste näh tuste juu', 'ste nähtuste juu'), updated_at = UTC_TIMESTAMP()
WHERE id = 61 AND document_id = 3 AND LOCATE(BINARY 'ste näh tuste juu', BINARY search_text) > 0;

-- 1967/17 OTSANI KINDLAD
UPDATE chapters SET body = REPLACE(body, CHAR(13 USING utf8mb4), '')
WHERE id = 62 AND document_id = 3 AND LOCATE(CHAR(13 USING utf8mb4), body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ust kir- ja,mis', 'ust kirja,mis'), updated_at = UTC_TIMESTAMP()
WHERE id = 62 AND document_id = 3 AND LOCATE(BINARY 'ust kir- ja,mis', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, CONCAT('<span class="page-mark" title="Lehekülg 152">152</span> - 192 <span class="unsure" title="Ebakindel sõna">[?]</span> -</p>', CHAR(10 USING utf8mb4), '<p><em>"Otsani kindlad"</em></p>', CHAR(10 USING utf8mb4), '<p>I.'), '<span class="page-mark" title="Lehekülg 152">152</span> I.'), updated_at = UTC_TIMESTAMP()
WHERE id = 62 AND document_id = 3 AND LOCATE(BINARY CONCAT('<span class="page-mark" title="Lehekülg 152">152</span> - 192 <span class="unsure" title="Ebakindel sõna">[?]</span> -</p>', CHAR(10 USING utf8mb4), '<p><em>"Otsani kindlad"</em></p>', CHAR(10 USING utf8mb4), '<p>I.'), BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ust kir ja mis', 'ust kirja mis'), updated_at = UTC_TIMESTAMP()
WHERE id = 62 AND document_id = 3 AND LOCATE(BINARY 'ust kir ja mis', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' otsani kindlad 192', ''), updated_at = UTC_TIMESTAMP()
WHERE id = 62 AND document_id = 3 AND LOCATE(BINARY ' otsani kindlad 192', BINARY search_text) > 0;

-- 1967/18 EESKUJULIK K-OGUDUS
UPDATE chapters SET body = REPLACE(body, CHAR(13 USING utf8mb4), '')
WHERE id = 63 AND document_id = 3 AND LOCATE(CHAR(13 USING utf8mb4), body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ead vil- ja ka ', 'ead vilja ka '), updated_at = UTC_TIMESTAMP()
WHERE id = 63 AND document_id = 3 AND LOCATE(BINARY 'ead vil- ja ka ', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, CONCAT('tea, <span class="page-mark" title="Lehekülg 164">164</span> - 164 <span class="unsure" title="Ebakindel sõna">[?]</span> -</p>', CHAR(10 USING utf8mb4), '<p>Eeskujulik kogudus</p>', CHAR(10 USING utf8mb4), '<p>kus on'), 'tea, <span class="page-mark" title="Lehekülg 164">164</span> kus on'), updated_at = UTC_TIMESTAMP()
WHERE id = 63 AND document_id = 3 AND LOCATE(BINARY CONCAT('tea, <span class="page-mark" title="Lehekülg 164">164</span> - 164 <span class="unsure" title="Ebakindel sõna">[?]</span> -</p>', CHAR(10 USING utf8mb4), '<p>Eeskujulik kogudus</p>', CHAR(10 USING utf8mb4), '<p>kus on'), BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, CONCAT('Jeruusalem-<span class="page-mark" title="Lehekülg 169">169</span> - 169<span class="unsure" title="Ebakindel sõna">[?]</span> -</p>', CHAR(10 USING utf8mb4), '<p><em>Eeskujulik kogudus</em></p>', CHAR(10 USING utf8mb4), '<p>mas ega'), 'Jeruusalemmas <span class="page-mark" title="Lehekülg 169">169</span> ega'), updated_at = UTC_TIMESTAMP()
WHERE id = 63 AND document_id = 3 AND LOCATE(BINARY CONCAT('Jeruusalem-<span class="page-mark" title="Lehekülg 169">169</span> - 169<span class="unsure" title="Ebakindel sõna">[?]</span> -</p>', CHAR(10 USING utf8mb4), '<p><em>Eeskujulik kogudus</em></p>', CHAR(10 USING utf8mb4), '<p>mas ega'), BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ead vil ja ka ', 'ead vilja ka '), updated_at = UTC_TIMESTAMP()
WHERE id = 63 AND document_id = 3 AND LOCATE(BINARY 'ead vil ja ka ', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'jeruusalem 169 eeskujulik kogudus mas', 'jeruusalemmas'), updated_at = UTC_TIMESTAMP()
WHERE id = 63 AND document_id = 3 AND LOCATE(BINARY 'jeruusalem 169 eeskujulik kogudus mas', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' 164 eeskujulik kogudus', ''), updated_at = UTC_TIMESTAMP()
WHERE id = 63 AND document_id = 3 AND LOCATE(BINARY ' 164 eeskujulik kogudus', BINARY search_text) > 0;

-- 1967/20 HINGE JANU
UPDATE chapters SET body = REPLACE(body, 'taeva ja maa loojat', 'taeva ja maa Loojat'), updated_at = UTC_TIMESTAMP()
WHERE id = 65 AND document_id = 3 AND LOCATE(BINARY 'taeva ja maa loojat', BINARY body) > 0;

-- 1967/22 LEIB JA SÕNA
UPDATE chapters SET body = REPLACE(body, 'toetume pühakirjale', 'toetume Pühakirjale'), updated_at = UTC_TIMESTAMP()
WHERE id = 67 AND document_id = 3 AND LOCATE(BINARY 'toetume pühakirjale', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ba, janune- ja ole', 'ba, januneja ole'), updated_at = UTC_TIMESTAMP()
WHERE id = 67 AND document_id = 3 AND LOCATE(BINARY 'ba, janune- ja ole', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'iba janune ja ole', 'iba januneja ole'), updated_at = UTC_TIMESTAMP()
WHERE id = 67 AND document_id = 3 AND LOCATE(BINARY 'iba janune ja ole', BINARY search_text) > 0;

-- 1967/23 PILK NEHEMIA USUELLU
UPDATE chapters SET body = REPLACE(body, CHAR(13 USING utf8mb4), '')
WHERE id = 68 AND document_id = 3 AND LOCATE(CHAR(13 USING utf8mb4), body) > 0;
UPDATE chapters SET body = REPLACE(body, CONCAT('suurimaks <span class="page-mark" title="Lehekülg 219">219</span> - 215<span class="unsure" title="Ebakindel sõna">[?]</span> -</p>', CHAR(10 USING utf8mb4), '<p><em>Pilk Nehemia usuellu</em></p>', CHAR(10 USING utf8mb4), '<p>patuseks'), 'suurimaks <span class="page-mark" title="Lehekülg 219">219</span> patuseks'), updated_at = UTC_TIMESTAMP()
WHERE id = 68 AND document_id = 3 AND LOCATE(BINARY CONCAT('suurimaks <span class="page-mark" title="Lehekülg 219">219</span> - 215<span class="unsure" title="Ebakindel sõna">[?]</span> -</p>', CHAR(10 USING utf8mb4), '<p><em>Pilk Nehemia usuellu</em></p>', CHAR(10 USING utf8mb4), '<p>patuseks'), BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, '215 pilk nehemia usuellu ', ''), updated_at = UTC_TIMESTAMP()
WHERE id = 68 AND document_id = 3 AND LOCATE(BINARY '215 pilk nehemia usuellu ', BINARY search_text) > 0;

-- 1967/24 AVATUD ALLIKAS
UPDATE chapters SET body = REPLACE(body, 'kka väl- ja" (J', 'kka välja" (J'), updated_at = UTC_TIMESTAMP()
WHERE id = 69 AND document_id = 3 AND LOCATE(BINARY 'kka väl- ja" (J', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'kka väl ja joh', 'kka välja joh'), updated_at = UTC_TIMESTAMP()
WHERE id = 69 AND document_id = 3 AND LOCATE(BINARY 'kka väl ja joh', BINARY search_text) > 0;

-- 1967/28 PALVED OMASTE PÄRAST
UPDATE chapters SET body = REPLACE(body, 'em> Äs- ja kuu', 'em> Äsja kuu'), updated_at = UTC_TIMESTAMP()
WHERE id = 73 AND document_id = 3 AND LOCATE(BINARY 'em> Äs- ja kuu', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, ' on äs- ja vab', ' on äsja vab'), updated_at = UTC_TIMESTAMP()
WHERE id = 73 AND document_id = 3 AND LOCATE(BINARY ' on äs- ja vab', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ord va- ja nõr', 'ord vaja nõr'), updated_at = UTC_TIMESTAMP()
WHERE id = 73 AND document_id = 3 AND LOCATE(BINARY 'ord va- ja nõr', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'õnikord va ja nõrgema', 'õnikord vaja nõrgema'), updated_at = UTC_TIMESTAMP()
WHERE id = 73 AND document_id = 3 AND LOCATE(BINARY 'õnikord va ja nõrgema', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 't ta on äs ja vabanen', 't ta on äsja vabanen'), updated_at = UTC_TIMESTAMP()
WHERE id = 73 AND document_id = 3 AND LOCATE(BINARY 't ta on äs ja vabanen', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'bi ajal äs ja kuulsim', 'bi ajal äsja kuulsim'), updated_at = UTC_TIMESTAMP()
WHERE id = 73 AND document_id = 3 AND LOCATE(BINARY 'bi ajal äs ja kuulsim', BINARY search_text) > 0;

-- 1967/29 SURIJA SÕNAD
UPDATE chapters SET body = REPLACE(body, 'ase kir- ja kir', 'ase kirja kir'), updated_at = UTC_TIMESTAMP()
WHERE id = 74 AND document_id = 3 AND LOCATE(BINARY 'ase kir- ja kir', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ase kir ja kir', 'ase kirja kir'), updated_at = UTC_TIMESTAMP()
WHERE id = 74 AND document_id = 3 AND LOCATE(BINARY 'ase kir ja kir', BINARY search_text) > 0;

-- 1967/31 ISSANDA PÄEV
UPDATE chapters SET body = REPLACE(body, 'me lunastaja ja kohtunik', 'me Lunastaja ja kohtunik'), updated_at = UTC_TIMESTAMP()
WHERE id = 76 AND document_id = 3 AND LOCATE(BINARY 'me lunastaja ja kohtunik', BINARY body) > 0;

-- 1967/35 KÄSK JA ARM
UPDATE chapters SET body = REPLACE(body, 'mis Jeesus-e Kri', 'mis Jeesuse Kri'), updated_at = UTC_TIMESTAMP()
WHERE id = 80 AND document_id = 3 AND LOCATE(BINARY 'mis Jeesus-e Kri', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'mis jeesus e kri', 'mis jeesuse kri'), updated_at = UTC_TIMESTAMP()
WHERE id = 80 AND document_id = 3 AND LOCATE(BINARY 'mis jeesus e kri', BINARY search_text) > 0;

-- 1967/36 TULETA MEELDE!
UPDATE chapters SET body = REPLACE(body, ' on va- ja oma', ' on vaja oma'), updated_at = UTC_TIMESTAMP()
WHERE id = 81 AND document_id = 3 AND LOCATE(BINARY ' on va- ja oma', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'leks on va ja oma süü', 'leks on vaja oma süü'), updated_at = UTC_TIMESTAMP()
WHERE id = 81 AND document_id = 3 AND LOCATE(BINARY 'leks on va ja oma süü', BINARY search_text) > 0;

-- 1968/2 USTAV SÕNA
UPDATE chapters SET body = REPLACE(body, 'patuste päästjast', 'patuste Päästjast'), updated_at = UTC_TIMESTAMP()
WHERE id = 83 AND document_id = 4 AND LOCATE(BINARY 'patuste päästjast', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'oma Pääst- ja ja ', 'oma Päästja ja '), updated_at = UTC_TIMESTAMP()
WHERE id = 83 AND document_id = 4 AND LOCATE(BINARY 'oma Pääst- ja ja ', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'oma pääst ja ja ', 'oma päästja ja '), updated_at = UTC_TIMESTAMP()
WHERE id = 83 AND document_id = 4 AND LOCATE(BINARY 'oma pääst ja ja ', BINARY search_text) > 0;

-- 1968/6 VAIKNE, KUID TUGEV
UPDATE chapters SET body = REPLACE(body, 'Jumala vaimust', 'Jumala Vaimust'), updated_at = UTC_TIMESTAMP()
WHERE id = 87 AND document_id = 4 AND LOCATE(BINARY 'Jumala vaimust', BINARY body) > 0;

-- 1968/7 ÄRATUSHÜÜD
UPDATE chapters SET body = REPLACE(body, 'Jumal kui looja', 'Jumal kui Looja'), updated_at = UTC_TIMESTAMP()
WHERE id = 88 AND document_id = 4 AND LOCATE(BINARY 'Jumal kui looja', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'Jumala tall, kes', 'Jumala Tall, kes'), updated_at = UTC_TIMESTAMP()
WHERE id = 88 AND document_id = 4 AND LOCATE(BINARY 'Jumala tall, kes', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, ' on va- ja tun', ' on vaja tun'), updated_at = UTC_TIMESTAMP()
WHERE id = 88 AND document_id = 4 AND LOCATE(BINARY ' on va- ja tun', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'inimesetund- ja', 'inimesetundja'), updated_at = UTC_TIMESTAMP()
WHERE id = 88 AND document_id = 4 AND LOCATE(BINARY 'inimesetund- ja', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'das p-eame sii', 'das peame sii'), updated_at = UTC_TIMESTAMP()
WHERE id = 88 AND document_id = 4 AND LOCATE(BINARY 'das p-eame sii', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ise võima-luse. Si', 'ise võimaluse. Si'), updated_at = UTC_TIMESTAMP()
WHERE id = 88 AND document_id = 4 AND LOCATE(BINARY 'ise võima-luse. Si', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ise võima luse sii', 'ise võimaluse sii'), updated_at = UTC_TIMESTAMP()
WHERE id = 88 AND document_id = 4 AND LOCATE(BINARY 'ise võima luse sii', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'das p eame sii', 'das peame sii'), updated_at = UTC_TIMESTAMP()
WHERE id = 88 AND document_id = 4 AND LOCATE(BINARY 'das p eame sii', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'inimesetund ja', 'inimesetundja'), updated_at = UTC_TIMESTAMP()
WHERE id = 88 AND document_id = 4 AND LOCATE(BINARY 'inimesetund ja', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'seks on va ja tunda o', 'seks on vaja tunda o'), updated_at = UTC_TIMESTAMP()
WHERE id = 88 AND document_id = 4 AND LOCATE(BINARY 'seks on va ja tunda o', BINARY search_text) > 0;

-- 1968/8 MITTEMÜÜDAV PÄRANDUS
UPDATE chapters SET body = REPLACE(body, 'kallid. Ka-s peaksid', 'kallid. Kas peaksid'), updated_at = UTC_TIMESTAMP()
WHERE id = 89 AND document_id = 4 AND LOCATE(BINARY 'kallid. Ka-s peaksid', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' kallid ka s peaksid', ' kallid kas peaksid'), updated_at = UTC_TIMESTAMP()
WHERE id = 89 AND document_id = 4 AND LOCATE(BINARY ' kallid ka s peaksid', BINARY search_text) > 0;

-- 1968/11 KOLM PÕHJUST MEELEPARANDAMISEKS
UPDATE chapters SET body = REPLACE(body, ' ja Juma-la läh', ' ja Jumala läh'), updated_at = UTC_TIMESTAMP()
WHERE id = 92 AND document_id = 4 AND LOCATE(BINARY ' ja Juma-la läh', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' ja juma la läh', ' ja jumala läh'), updated_at = UTC_TIMESTAMP()
WHERE id = 92 AND document_id = 4 AND LOCATE(BINARY ' ja juma la läh', BINARY search_text) > 0;

-- 1968/12 KINDEL KANNATUSES
UPDATE chapters SET body = REPLACE(body, 'les Jesa- ja (53', 'les Jesaja (53'), updated_at = UTC_TIMESTAMP()
WHERE id = 93 AND document_id = 4 AND LOCATE(BINARY 'les Jesa- ja (53', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'pib nii na-gu laps õp', 'pib nii nagu laps õp'), updated_at = UTC_TIMESTAMP()
WHERE id = 93 AND document_id = 4 AND LOCATE(BINARY 'pib nii na-gu laps õp', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'pib nii na gu laps õp', 'pib nii nagu laps õp'), updated_at = UTC_TIMESTAMP()
WHERE id = 93 AND document_id = 4 AND LOCATE(BINARY 'pib nii na gu laps õp', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'les jesa ja 53 ', 'les jesaja 53 '), updated_at = UTC_TIMESTAMP()
WHERE id = 93 AND document_id = 4 AND LOCATE(BINARY 'les jesa ja 53 ', BINARY search_text) > 0;

-- 1968/13 VAEN JEESUSE VASTU
UPDATE chapters SET body = REPLACE(body, 'nud väl- ja mõe', 'nud välja mõe'), updated_at = UTC_TIMESTAMP()
WHERE id = 94 AND document_id = 4 AND LOCATE(BINARY 'nud väl- ja mõe', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'nud väl ja mõe', 'nud välja mõe'), updated_at = UTC_TIMESTAMP()
WHERE id = 94 AND document_id = 4 AND LOCATE(BINARY 'nud väl ja mõe', BINARY search_text) > 0;

-- 1968/15 KEETSEMANI PALVE
UPDATE chapters SET body = REPLACE(body, 'kaugusel- aiast', 'kaugusel aiast'), updated_at = UTC_TIMESTAMP()
WHERE id = 96 AND document_id = 4 AND LOCATE(BINARY 'kaugusel- aiast', BINARY body) > 0;

-- 1968/16 KRISTUS JA KAIVAS
UPDATE chapters SET body = REPLACE(body, 'tte,eluand- ja pid', 'tte,eluandja pid'), updated_at = UTC_TIMESTAMP()
WHERE id = 97 AND document_id = 4 AND LOCATE(BINARY 'tte,eluand- ja pid', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'tte eluand ja pid', 'tte eluandja pid'), updated_at = UTC_TIMESTAMP()
WHERE id = 97 AND document_id = 4 AND LOCATE(BINARY 'tte eluand ja pid', BINARY search_text) > 0;

-- 1968/17 TÕSIASI, ÕPETUS JA JÕUD.
UPDATE chapters SET body = REPLACE(body, 'Kuuldud pühakirja osas', 'Kuuldud Pühakirja osas'), updated_at = UTC_TIMESTAMP()
WHERE id = 98 AND document_id = 4 AND LOCATE(BINARY 'Kuuldud pühakirja osas', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ala Po- ja <em', 'ala Poja <em'), updated_at = UTC_TIMESTAMP()
WHERE id = 98 AND document_id = 4 AND LOCATE(BINARY 'ala Po- ja <em', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ndamise praegune', 'ndamise poeg:poja praegune'), updated_at = UTC_TIMESTAMP()
WHERE id = 98 AND document_id = 4 AND LOCATE(BINARY 'ndamise praegune', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' jumala po ja inimese', ' jumala poja inimese'), updated_at = UTC_TIMESTAMP()
WHERE id = 98 AND document_id = 4 AND LOCATE(BINARY ' jumala po ja inimese', BINARY search_text) > 0;

-- 1968/18 UUS LOOTUS
UPDATE chapters SET body = REPLACE(body, CHAR(13 USING utf8mb4), '')
WHERE id = 99 AND document_id = 4 AND LOCATE(CHAR(13 USING utf8mb4), body) > 0;
UPDATE chapters SET body = REPLACE(body, 'Jumala vaimu templiks', 'Jumala Vaimu templiks'), updated_at = UTC_TIMESTAMP()
WHERE id = 99 AND document_id = 4 AND LOCATE(BINARY 'Jumala vaimu templiks', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'oma kir- ja, mi', 'oma kirja, mi'), updated_at = UTC_TIMESTAMP()
WHERE id = 99 AND document_id = 4 AND LOCATE(BINARY 'oma kir- ja, mi', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, CONCAT('nende <span class="page-mark" title="Lehekülg 164">164</span> -164-<span class="unsure" title="Ebakindel sõna">[?]</span></p>', CHAR(10 USING utf8mb4), '<p>Uus lootus</p>', CHAR(10 USING utf8mb4), '<p>inimeste'), 'nende <span class="page-mark" title="Lehekülg 164">164</span> inimeste'), updated_at = UTC_TIMESTAMP()
WHERE id = 99 AND document_id = 4 AND LOCATE(BINARY CONCAT('nende <span class="page-mark" title="Lehekülg 164">164</span> -164-<span class="unsure" title="Ebakindel sõna">[?]</span></p>', CHAR(10 USING utf8mb4), '<p>Uus lootus</p>', CHAR(10 USING utf8mb4), '<p>inimeste'), BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'innitab kirjutam', 'innitab kiri:kirja kirjutam'), updated_at = UTC_TIMESTAMP()
WHERE id = 99 AND document_id = 4 AND LOCATE(BINARY 'innitab kirjutam', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'oma kir ja mil', 'oma kirja mil'), updated_at = UTC_TIMESTAMP()
WHERE id = 99 AND document_id = 4 AND LOCATE(BINARY 'oma kir ja mil', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' 164 uus lootus', ''), updated_at = UTC_TIMESTAMP()
WHERE id = 99 AND document_id = 4 AND LOCATE(BINARY ' 164 uus lootus', BINARY search_text) > 0;

-- 1968/19 HEADUS EI HÄVI
UPDATE chapters SET body = REPLACE(body, CHAR(13 USING utf8mb4), '')
WHERE id = 100 AND document_id = 4 AND LOCATE(CHAR(13 USING utf8mb4), body) > 0;
UPDATE chapters SET body = REPLACE(body, 'sid väl- ja kah', 'sid välja kah'), updated_at = UTC_TIMESTAMP()
WHERE id = 100 AND document_id = 4 AND LOCATE(BINARY 'sid väl- ja kah', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, CONCAT('evangeeliumi <span class="page-mark" title="Lehekülg 177">177</span> -177<span class="unsure" title="Ebakindel sõna">[?]</span>-</p>', CHAR(10 USING utf8mb4), '<p><em>Headus ei hävi</em></p>', CHAR(10 USING utf8mb4), '<p>on endast'), 'evangeeliumi <span class="page-mark" title="Lehekülg 177">177</span> on endast'), updated_at = UTC_TIMESTAMP()
WHERE id = 100 AND document_id = 4 AND LOCATE(BINARY CONCAT('evangeeliumi <span class="page-mark" title="Lehekülg 177">177</span> -177<span class="unsure" title="Ebakindel sõna">[?]</span>-</p>', CHAR(10 USING utf8mb4), '<p><em>Headus ei hävi</em></p>', CHAR(10 USING utf8mb4), '<p>on endast'), BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'sid väl ja kah', 'sid välja kah'), updated_at = UTC_TIMESTAMP()
WHERE id = 100 AND document_id = 4 AND LOCATE(BINARY 'sid väl ja kah', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, '177 headus ei hävi ', ''), updated_at = UTC_TIMESTAMP()
WHERE id = 100 AND document_id = 4 AND LOCATE(BINARY '177 headus ei hävi ', BINARY search_text) > 0;

-- 1968/20 KOHTUMINE RISTI ALL
UPDATE chapters SET body = REPLACE(body, 'iks pidi- surema ris', 'iks pidi surema ris'), updated_at = UTC_TIMESTAMP()
WHERE id = 101 AND document_id = 4 AND LOCATE(BINARY 'iks pidi- surema ris', BINARY body) > 0;

-- 1968/21 VAIMULIK USUELU
UPDATE chapters SET body = REPLACE(body, 'va-</em> <em>ja', 'vaja'), updated_at = UTC_TIMESTAMP()
WHERE id = 102 AND document_id = 4 AND LOCATE(BINARY 'va-</em> <em>ja', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'seks on va ja jaotada', 'seks on vaja jaotada'), updated_at = UTC_TIMESTAMP()
WHERE id = 102 AND document_id = 4 AND LOCATE(BINARY 'seks on va ja jaotada', BINARY search_text) > 0;

-- 1968/23 VÄIKSUSE KAUDU JUMALA RIIKI
UPDATE chapters SET body = REPLACE(body, 'Jumala vaim näitama', 'Jumala Vaim näitama'), updated_at = UTC_TIMESTAMP()
WHERE id = 104 AND document_id = 4 AND LOCATE(BINARY 'Jumala vaim näitama', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, ' ja käski- ja. Ku', ' ja käskija. Ku'), updated_at = UTC_TIMESTAMP()
WHERE id = 104 AND document_id = 4 AND LOCATE(BINARY ' ja käski- ja. Ku', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' ja käski ja kui', ' ja käskija kui'), updated_at = UTC_TIMESTAMP()
WHERE id = 104 AND document_id = 4 AND LOCATE(BINARY ' ja käski ja kui', BINARY search_text) > 0;

-- 1968/24 JUMALATEENISTUS MAAVALITSEJA PALEES
UPDATE chapters SET body = REPLACE(body, ' ta rää-giks ka ', ' ta räägiks ka '), updated_at = UTC_TIMESTAMP()
WHERE id = 105 AND document_id = 4 AND LOCATE(BINARY ' ta rää-giks ka ', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'rääkima:rääkinud:rääkis', 'rääkima:räägiks:rääkinud:rääkis'), updated_at = UTC_TIMESTAMP()
WHERE id = 105 AND document_id = 4 AND LOCATE(BINARY 'rääkima:rääkinud:rääkis', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' ta rää giks ka ', ' ta räägiks ka '), updated_at = UTC_TIMESTAMP()
WHERE id = 105 AND document_id = 4 AND LOCATE(BINARY ' ta rää giks ka ', BINARY search_text) > 0;

-- 1968/26 JAHEDA SÜDAMEGA SÕBER
UPDATE chapters SET body = REPLACE(body, 'andeksandjaks ja päästjaks', 'andeksandjaks ja Päästjaks'), updated_at = UTC_TIMESTAMP()
WHERE id = 107 AND document_id = 4 AND LOCATE(BINARY 'andeksandjaks ja päästjaks', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'Pääst-</em> <em>ja', 'Päästja'), updated_at = UTC_TIMESTAMP()
WHERE id = 107 AND document_id = 4 AND LOCATE(BINARY 'Pääst-</em> <em>ja', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' ka pääst ja pat', ' ka päästja pat'), updated_at = UTC_TIMESTAMP()
WHERE id = 107 AND document_id = 4 AND LOCATE(BINARY ' ka pääst ja pat', BINARY search_text) > 0;

-- 1968/29 RASKUSTUNNIL
UPDATE chapters SET body = REPLACE(body, 'va-</em> <em>ja', 'vaja'), updated_at = UTC_TIMESTAMP()
WHERE id = 110 AND document_id = 4 AND LOCATE(BINARY 'va-</em> <em>ja', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, ' on va- ja ala', ' on vaja ala'), updated_at = UTC_TIMESTAMP()
WHERE id = 110 AND document_id = 4 AND LOCATE(BINARY ' on va- ja ala', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' nõu on va ja alandli', ' nõu on vaja alandli'), updated_at = UTC_TIMESTAMP()
WHERE id = 110 AND document_id = 4 AND LOCATE(BINARY ' nõu on va ja alandli', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'üüd oli va ja hakata ', 'üüd oli vaja hakata '), updated_at = UTC_TIMESTAMP()
WHERE id = 110 AND document_id = 4 AND LOCATE(BINARY 'üüd oli va ja hakata ', BINARY search_text) > 0;

-- 1968/30 JEESUS NAINI LINNA VÄRAVAS
UPDATE chapters SET body = REPLACE(body, 'nti väl- ja sur', 'nti välja sur'), updated_at = UTC_TIMESTAMP()
WHERE id = 111 AND document_id = 4 AND LOCATE(BINARY 'nti väl- ja sur', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, ' ja po- ja vah', ' ja poja vah'), updated_at = UTC_TIMESTAMP()
WHERE id = 111 AND document_id = 4 AND LOCATE(BINARY ' ja po- ja vah', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'nud kandma:kantakse kao', 'nud kandma:kantakse:kanti kao'), updated_at = UTC_TIMESTAMP()
WHERE id = 111 AND document_id = 4 AND LOCATE(BINARY 'nud kandma:kantakse kao', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' ema ja po ja vahel i', ' ema ja poja vahel i'), updated_at = UTC_TIMESTAMP()
WHERE id = 111 AND document_id = 4 AND LOCATE(BINARY ' ema ja po ja vahel i', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'nti väl ja sur', 'nti välja sur'), updated_at = UTC_TIMESTAMP()
WHERE id = 111 AND document_id = 4 AND LOCATE(BINARY 'nti väl ja sur', BINARY search_text) > 0;

-- 1968/31 OLED SINA SEE ?
UPDATE chapters SET body = REPLACE(body, CHAR(13 USING utf8mb4), '')
WHERE id = 112 AND document_id = 4 AND LOCATE(CHAR(13 USING utf8mb4), body) > 0;
UPDATE chapters SET body = REPLACE(body, 'use vil- ja. Si', 'use vilja. Si'), updated_at = UTC_TIMESTAMP()
WHERE id = 112 AND document_id = 4 AND LOCATE(BINARY 'use vil- ja. Si', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, CONCAT('Jo-<span class="page-mark" title="Lehekülg 286">286</span> -286<span class="unsure" title="Ebakindel sõna">[?]</span>-</p>', CHAR(10 USING utf8mb4), '<p><em>Oled sina see?</em></p>', CHAR(10 USING utf8mb4), '<p>hannes kõrbesse'), 'Johannes <span class="page-mark" title="Lehekülg 286">286</span> kõrbesse'), updated_at = UTC_TIMESTAMP()
WHERE id = 112 AND document_id = 4 AND LOCATE(BINARY CONCAT('Jo-<span class="page-mark" title="Lehekülg 286">286</span> -286<span class="unsure" title="Ebakindel sõna">[?]</span>-</p>', CHAR(10 USING utf8mb4), '<p><em>Oled sina see?</em></p>', CHAR(10 USING utf8mb4), '<p>hannes kõrbesse'), BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ':viitas visklabi', ':viitas vili:vilja visklabi'), updated_at = UTC_TIMESTAMP()
WHERE id = 112 AND document_id = 4 AND LOCATE(BINARY ':viitas visklabi', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'use vil ja sii', 'use vilja sii'), updated_at = UTC_TIMESTAMP()
WHERE id = 112 AND document_id = 4 AND LOCATE(BINARY 'use vil ja sii', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'jo 286 oled sina see hannes', 'johannes'), updated_at = UTC_TIMESTAMP()
WHERE id = 112 AND document_id = 4 AND LOCATE(BINARY 'jo 286 oled sina see hannes', BINARY search_text) > 0;

-- 1968/33 JULGUSE SALADUS
UPDATE chapters SET body = REPLACE(body, 'inimese Poeg', 'Inimese Poeg'), updated_at = UTC_TIMESTAMP()
WHERE id = 114 AND document_id = 4 AND LOCATE(BINARY 'inimese Poeg', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ule Kolgata-t.Nen', 'ule Kolgatat.Nen'), updated_at = UTC_TIMESTAMP()
WHERE id = 114 AND document_id = 4 AND LOCATE(BINARY 'ule Kolgata-t.Nen', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ule kolgata t nen', 'ule kolgatat nen'), updated_at = UTC_TIMESTAMP()
WHERE id = 114 AND document_id = 4 AND LOCATE(BINARY 'ule kolgata t nen', BINARY search_text) > 0;

-- 1968/36 TARKUSE LASTE OTSUS
UPDATE chapters SET body = REPLACE(body, 'sti vil- ja kan', 'sti vilja kan'), updated_at = UTC_TIMESTAMP()
WHERE id = 117 AND document_id = 4 AND LOCATE(BINARY 'sti vil- ja kan', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ihkavad väljuma:', 'ihkavad vili:vilja väljuma:'), updated_at = UTC_TIMESTAMP()
WHERE id = 117 AND document_id = 4 AND LOCATE(BINARY 'ihkavad väljuma:', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'sti vil ja kan', 'sti vilja kan'), updated_at = UTC_TIMESTAMP()
WHERE id = 117 AND document_id = 4 AND LOCATE(BINARY 'sti vil ja kan', BINARY search_text) > 0;

-- 1968/37 JUMALA SÕNA EI OLE AHELDATUD
UPDATE chapters SET body = REPLACE(body, 'pühakirja seletamiseks', 'Pühakirja seletamiseks'), updated_at = UTC_TIMESTAMP()
WHERE id = 118 AND document_id = 4 AND LOCATE(BINARY 'pühakirja seletamiseks', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'vähesed pühakir- ja osad', 'vähesed Pühakir- ja osad'), updated_at = UTC_TIMESTAMP()
WHERE id = 118 AND document_id = 4 AND LOCATE(BINARY 'vähesed pühakir- ja osad', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'kooskõlas pühakirjaga', 'kooskõlas Pühakirjaga'), updated_at = UTC_TIMESTAMP()
WHERE id = 118 AND document_id = 4 AND LOCATE(BINARY 'kooskõlas pühakirjaga', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'sed Pühakir- ja osa', 'sed Pühakirja osa'), updated_at = UTC_TIMESTAMP()
WHERE id = 118 AND document_id = 4 AND LOCATE(BINARY 'sed Pühakir- ja osa', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ud, milla-l mei', 'ud, millal mei'), updated_at = UTC_TIMESTAMP()
WHERE id = 118 AND document_id = 4 AND LOCATE(BINARY 'ud, milla-l mei', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'nud milla l mei', 'nud millal mei'), updated_at = UTC_TIMESTAMP()
WHERE id = 118 AND document_id = 4 AND LOCATE(BINARY 'nud milla l mei', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'sed pühakir ja osa', 'sed pühakirja osa'), updated_at = UTC_TIMESTAMP()
WHERE id = 118 AND document_id = 4 AND LOCATE(BINARY 'sed pühakir ja osa', BINARY search_text) > 0;

-- 1968/38 PÄÄSTEV SÕNA
UPDATE chapters SET body = REPLACE(body, 'maavalitse- ja', 'maavalitseja'), updated_at = UTC_TIMESTAMP()
WHERE id = 119 AND document_id = 4 AND LOCATE(BINARY 'maavalitse- ja', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ine kuula- ja sai', 'ine kuulaja sai'), updated_at = UTC_TIMESTAMP()
WHERE id = 119 AND document_id = 4 AND LOCATE(BINARY 'ine kuula- ja sai', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'kuulama:kuula:kuulas:kuulata', 'kuulama:kuulas:kuulata'), updated_at = UTC_TIMESTAMP()
WHERE id = 119 AND document_id = 4 AND LOCATE(BINARY 'kuulama:kuula:kuulas:kuulata', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ine kuula ja sai', 'ine kuulaja sai'), updated_at = UTC_TIMESTAMP()
WHERE id = 119 AND document_id = 4 AND LOCATE(BINARY 'ine kuula ja sai', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'dea maavalitse ja asu', 'dea maavalitseja asu'), updated_at = UTC_TIMESTAMP()
WHERE id = 119 AND document_id = 4 AND LOCATE(BINARY 'dea maavalitse ja asu', BINARY search_text) > 0;

-- 1968/39 SURELIKUD ELU TEEL
UPDATE chapters SET body = REPLACE(body, 'oma kir- ja 7.p', 'oma kirja 7.p'), updated_at = UTC_TIMESTAMP()
WHERE id = 120 AND document_id = 4 AND LOCATE(BINARY 'oma kir- ja 7.p', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'inkinud kirjelda', 'inkinud kiri:kirja kirjelda'), updated_at = UTC_TIMESTAMP()
WHERE id = 120 AND document_id = 4 AND LOCATE(BINARY 'inkinud kirjelda', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'oma kir ja 7 p', 'oma kirja 7 p'), updated_at = UTC_TIMESTAMP()
WHERE id = 120 AND document_id = 4 AND LOCATE(BINARY 'oma kir ja 7 p', BINARY search_text) > 0;

-- 1968/40 ISSANDALE VALMISTATUD RAHVAS
UPDATE chapters SET body = REPLACE(body, 'uba Jesa- ja kau', 'uba Jesaja kau'), updated_at = UTC_TIMESTAMP()
WHERE id = 121 AND document_id = 4 AND LOCATE(BINARY 'uba Jesa- ja kau', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'hannese a-jal ei olnu', 'hannese ajal ei olnu'), updated_at = UTC_TIMESTAMP()
WHERE id = 121 AND document_id = 4 AND LOCATE(BINARY 'hannese a-jal ei olnu', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'hannese a jal ei olnu', 'hannese ajal ei olnu'), updated_at = UTC_TIMESTAMP()
WHERE id = 121 AND document_id = 4 AND LOCATE(BINARY 'hannese a jal ei olnu', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'uba jesa ja kau', 'uba jesaja kau'), updated_at = UTC_TIMESTAMP()
WHERE id = 121 AND document_id = 4 AND LOCATE(BINARY 'uba jesa ja kau', BINARY search_text) > 0;

-- 1968/41 JUMALA TÜHISTATUD NÕU
UPDATE chapters SET body = REPLACE(body, CHAR(13 USING utf8mb4), '')
WHERE id = 122 AND document_id = 4 AND LOCATE(CHAR(13 USING utf8mb4), body) > 0;
UPDATE chapters SET body = REPLACE(body, ' on va- ja vai', ' on vaja vai'), updated_at = UTC_TIMESTAMP()
WHERE id = 122 AND document_id = 4 AND LOCATE(BINARY ' on va- ja vai', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, CONCAT('ini-<span class="page-mark" title="Lehekülg 391">391</span> -391-<span class="unsure" title="Ebakindel sõna">[?]</span></p>', CHAR(10 USING utf8mb4), '<p><em>Jumala tühistatud nõu</em></p>', CHAR(10 USING utf8mb4), '<p>mesi, kes'), 'inimesi, <span class="page-mark" title="Lehekülg 391">391</span> kes'), updated_at = UTC_TIMESTAMP()
WHERE id = 122 AND document_id = 4 AND LOCATE(BINARY CONCAT('ini-<span class="page-mark" title="Lehekülg 391">391</span> -391-<span class="unsure" title="Ebakindel sõna">[?]</span></p>', CHAR(10 USING utf8mb4), '<p><em>Jumala tühistatud nõu</em></p>', CHAR(10 USING utf8mb4), '<p>mesi, kes'), BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'aäda on va ja vaid jä', 'aäda on vaja vaid jä'), updated_at = UTC_TIMESTAMP()
WHERE id = 122 AND document_id = 4 AND LOCATE(BINARY 'aäda on va ja vaid jä', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'tühistama:tühistab:tühistada:tühistanud:tühistas:tühistasid:tühistatud', 'tühistama:tühistab:tühistada:tühistanud:tühistas:tühistasid'), updated_at = UTC_TIMESTAMP()
WHERE id = 122 AND document_id = 4 AND LOCATE(BINARY 'tühistama:tühistab:tühistada:tühistanud:tühistas:tühistasid:tühistatud', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ini 391 jumala tühistatud nõu mesi', 'inimesi'), updated_at = UTC_TIMESTAMP()
WHERE id = 122 AND document_id = 4 AND LOCATE(BINARY 'ini 391 jumala tühistatud nõu mesi', BINARY search_text) > 0;

-- 1968/42 SUUR RÕÕM
UPDATE chapters SET body = REPLACE(body, 'nas Õnnistegi- ja, ke', 'nas Õnnistegija, ke'), updated_at = UTC_TIMESTAMP()
WHERE id = 123 AND document_id = 4 AND LOCATE(BINARY 'nas Õnnistegi- ja, ke', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'kes avava-d tem', 'kes avavad tem'), updated_at = UTC_TIMESTAMP()
WHERE id = 123 AND document_id = 4 AND LOCATE(BINARY 'kes avava-d tem', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'nud avama:avagem ava', 'nud avama:avagem:avavad ava'), updated_at = UTC_TIMESTAMP()
WHERE id = 123 AND document_id = 4 AND LOCATE(BINARY 'nud avama:avagem ava', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'kes avava d tem', 'kes avavad tem'), updated_at = UTC_TIMESTAMP()
WHERE id = 123 AND document_id = 4 AND LOCATE(BINARY 'kes avava d tem', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'nas õnnistegi ja kes', 'nas õnnistegija kes'), updated_at = UTC_TIMESTAMP()
WHERE id = 123 AND document_id = 4 AND LOCATE(BINARY 'nas õnnistegi ja kes', BINARY search_text) > 0;

-- 1968/43 "KUI AEG TÄIS SAI"
UPDATE chapters SET body = REPLACE(body, ' ja kur- ja vah', ' ja kurja vah'), updated_at = UTC_TIMESTAMP()
WHERE id = 124 AND document_id = 4 AND LOCATE(BINARY ' ja kur- ja vah', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, ' on se-lles, mi', ' on selles, mi'), updated_at = UTC_TIMESTAMP()
WHERE id = 124 AND document_id = 4 AND LOCATE(BINARY ' on se-lles, mi', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, ' me ela-me. Kr', ' me elame. Kr'), updated_at = UTC_TIMESTAMP()
WHERE id = 124 AND document_id = 4 AND LOCATE(BINARY ' me ela-me. Kr', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'b:kurvad kuritar', 'b:kurvad kuri:kurja kuritar'), updated_at = UTC_TIMESTAMP()
WHERE id = 124 AND document_id = 4 AND LOCATE(BINARY 'b:kurvad kuritar', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'elama:ela:elavad', 'elama:elame:elavad'), updated_at = UTC_TIMESTAMP()
WHERE id = 124 AND document_id = 4 AND LOCATE(BINARY 'elama:ela:elavad', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' me ela me kri', ' me elame kri'), updated_at = UTC_TIMESTAMP()
WHERE id = 124 AND document_id = 4 AND LOCATE(BINARY ' me ela me kri', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' ja kur ja vah', ' ja kurja vah'), updated_at = UTC_TIMESTAMP()
WHERE id = 124 AND document_id = 4 AND LOCATE(BINARY ' ja kur ja vah', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' on se lles mid', ' on selles mid'), updated_at = UTC_TIMESTAMP()
WHERE id = 124 AND document_id = 4 AND LOCATE(BINARY ' on se lles mid', BINARY search_text) > 0;

-- 1968/44 "MEIE LÄHEME LENNATES ÄRA"
UPDATE chapters SET body = REPLACE(body, 'va-</em> <em>ja', 'vaja'), updated_at = UTC_TIMESTAMP()
WHERE id = 125 AND document_id = 4 AND LOCATE(BINARY 'va-</em> <em>ja', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'sele on va ja lisada ', 'sele on vaja lisada '), updated_at = UTC_TIMESTAMP()
WHERE id = 125 AND document_id = 4 AND LOCATE(BINARY 'sele on va ja lisada ', BINARY search_text) > 0;

-- 1969/2 UUE AASTA PALVE
UPDATE chapters SET body = REPLACE(body, ' ta 19- aastane pim', ' ta 19-aastane pim'), updated_at = UTC_TIMESTAMP()
WHERE id = 127 AND document_id = 5 AND LOCATE(BINARY ' ta 19- aastane pim', BINARY body) > 0;

-- 1969/3 NOOR JEESUS TEMPLIS
UPDATE chapters SET body = REPLACE(body, 'Jumala vaim elab', 'Jumala Vaim elab'), updated_at = UTC_TIMESTAMP()
WHERE id = 128 AND document_id = 5 AND LOCATE(BINARY 'Jumala vaim elab', BINARY body) > 0;

-- 1969/4 JEESUS PATUSTE HULGAS
UPDATE chapters SET body = REPLACE(body, 'jumalikku päästjat', 'jumalikku Päästjat'), updated_at = UTC_TIMESTAMP()
WHERE id = 129 AND document_id = 5 AND LOCATE(BINARY 'jumalikku päästjat', BINARY body) > 0;

-- 1969/7 KARJANE KADUNUTE HULGAS
UPDATE chapters SET body = REPLACE(body, 'sin po- ja." T', 'sin poja." T'), updated_at = UTC_TIMESTAMP()
WHERE id = 132 AND document_id = 5 AND LOCATE(BINARY 'sin po- ja." T', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'aotasin po ja ta ei s', 'aotasin poja ta ei s'), updated_at = UTC_TIMESTAMP()
WHERE id = 132 AND document_id = 5 AND LOCATE(BINARY 'aotasin po ja ta ei s', BINARY search_text) > 0;

-- 1969/8 "KÜLVAJA LÄKS VÄLJA"
UPDATE chapters SET body = REPLACE(body, 'ust külva- ja oma', 'ust külvaja oma'), updated_at = UTC_TIMESTAMP()
WHERE id = 133 AND document_id = 5 AND LOCATE(BINARY 'ust külva- ja oma', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'kuuluta-</em> <em>ja', 'kuulutaja'), updated_at = UTC_TIMESTAMP()
WHERE id = 133 AND document_id = 5 AND LOCATE(BINARY 'kuuluta-</em> <em>ja', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'külvama:külva:külvas:külvatud', 'külvama:külvas:külvatud'), updated_at = UTC_TIMESTAMP()
WHERE id = 133 AND document_id = 5 AND LOCATE(BINARY 'külvama:külva:külvas:külvatud', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'kuuld:kuuluta ', ''), updated_at = UTC_TIMESTAMP()
WHERE id = 133 AND document_id = 5 AND LOCATE(BINARY 'kuuld:kuuluta ', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'iga kuuluta ja süd', 'iga kuulutaja süd'), updated_at = UTC_TIMESTAMP()
WHERE id = 133 AND document_id = 5 AND LOCATE(BINARY 'iga kuuluta ja süd', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ust külva ja oma', 'ust külvaja oma'), updated_at = UTC_TIMESTAMP()
WHERE id = 133 AND document_id = 5 AND LOCATE(BINARY 'ust külva ja oma', BINARY search_text) > 0;

-- 1969/9 "SEEME ON JUMALA SÕNA"
UPDATE chapters SET body = REPLACE(body, 'külva-</em> <em>ja', 'külvaja'), updated_at = UTC_TIMESTAMP()
WHERE id = 134 AND document_id = 5 AND LOCATE(BINARY 'külva-</em> <em>ja', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'eda vil- ja! Ja', 'eda vilja! Ja'), updated_at = UTC_TIMESTAMP()
WHERE id = 134 AND document_id = 5 AND LOCATE(BINARY 'eda vil- ja! Ja', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'külvama:külva:külvas:külvatud', 'külvama:külvas:külvatud'), updated_at = UTC_TIMESTAMP()
WHERE id = 134 AND document_id = 5 AND LOCATE(BINARY 'külvama:külva:külvas:külvatud', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'eda vil ja ja ', 'eda vilja ja '), updated_at = UTC_TIMESTAMP()
WHERE id = 134 AND document_id = 5 AND LOCATE(BINARY 'eda vil ja ja ', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ake külva ja peo', 'ake külvaja peo'), updated_at = UTC_TIMESTAMP()
WHERE id = 134 AND document_id = 5 AND LOCATE(BINARY 'ake külva ja peo', BINARY search_text) > 0;

-- 1969/10 "NEED, KES SÕNA KUULEVAD"
UPDATE chapters SET body = REPLACE(body, 'sid vil- ja. Ne', 'sid vilja. Ne'), updated_at = UTC_TIMESTAMP()
WHERE id = 135 AND document_id = 5 AND LOCATE(BINARY 'sid vil- ja. Ne', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'liidus- kurjade', 'liidus kurjade'), updated_at = UTC_TIMESTAMP()
WHERE id = 135 AND document_id = 5 AND LOCATE(BINARY 'liidus- kurjade', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'sid vil ja nen', 'sid vilja nen'), updated_at = UTC_TIMESTAMP()
WHERE id = 135 AND document_id = 5 AND LOCATE(BINARY 'sid vil ja nen', BINARY search_text) > 0;

-- 1969/11 JEESUS KUI KANNATAJA SULANE
UPDATE chapters SET body = REPLACE(body, 'inimkonna lunastajaks', 'inimkonna Lunastajaks'), updated_at = UTC_TIMESTAMP()
WHERE id = 136 AND document_id = 5 AND LOCATE(BINARY 'inimkonna lunastajaks', BINARY body) > 0;

-- 1969/14 VEERETATUD KIVI
UPDATE chapters SET body = REPLACE(body, 'ala ko- ja poo', 'ala koja poo'), updated_at = UTC_TIMESTAMP()
WHERE id = 139 AND document_id = 5 AND LOCATE(BINARY 'ala ko- ja poo', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'oli va- ja paa', 'oli vaja paa'), updated_at = UTC_TIMESTAMP()
WHERE id = 139 AND document_id = 5 AND LOCATE(BINARY 'oli va- ja paa', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ive koda:kojas kog', 'ive koda:koja:kojas kog'), updated_at = UTC_TIMESTAMP()
WHERE id = 139 AND document_id = 5 AND LOCATE(BINARY 'ive koda:kojas kog', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'val oli va ja paasapü', 'val oli vaja paasapü'), updated_at = UTC_TIMESTAMP()
WHERE id = 139 AND document_id = 5 AND LOCATE(BINARY 'val oli va ja paasapü', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' jumala ko ja poole a', ' jumala koja poole a'), updated_at = UTC_TIMESTAMP()
WHERE id = 139 AND document_id = 5 AND LOCATE(BINARY ' jumala ko ja poole a', BINARY search_text) > 0;

-- 1969/15 "VAADAKE... ET MINA SEE OLEN!"
UPDATE chapters SET body = REPLACE(body, 'Jumala vaimu juhtimisele', 'Jumala Vaimu juhtimisele'), updated_at = UTC_TIMESTAMP()
WHERE id = 140 AND document_id = 5 AND LOCATE(BINARY 'Jumala vaimu juhtimisele', BINARY body) > 0;

-- 1969/17 MINA OLEN MAAILMA VALGUS
UPDATE chapters SET body = REPLACE(body, 'oma küsimu-sele vas', 'oma küsimusele vas'), updated_at = UTC_TIMESTAMP()
WHERE id = 142 AND document_id = 5 AND LOCATE(BINARY 'oma küsimu-sele vas', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'oma küsimu sele vas', 'oma küsimusele vas'), updated_at = UTC_TIMESTAMP()
WHERE id = 142 AND document_id = 5 AND LOCATE(BINARY 'oma küsimu sele vas', BINARY search_text) > 0;

-- 1969/18 "MINA OLEN ELULEIB"
UPDATE chapters SET body = REPLACE(body, 'dis tarbi- ja ham', 'dis tarbija ham'), updated_at = UTC_TIMESTAMP()
WHERE id = 143 AND document_id = 5 AND LOCATE(BINARY 'dis tarbi- ja ham', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'tarbima:tarbi ', ''), updated_at = UTC_TIMESTAMP()
WHERE id = 143 AND document_id = 5 AND LOCATE(BINARY 'tarbima:tarbi ', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'dis tarbi ja ham', 'dis tarbija ham'), updated_at = UTC_TIMESTAMP()
WHERE id = 143 AND document_id = 5 AND LOCATE(BINARY 'dis tarbi ja ham', BINARY search_text) > 0;

-- 1969/19 "MINA OLEN VIINAPUU"
UPDATE chapters SET body = REPLACE(body, 'Vajame vahemeest', 'Vajame Vahemeest'), updated_at = UTC_TIMESTAMP()
WHERE id = 144 AND document_id = 5 AND LOCATE(BINARY 'Vajame vahemeest', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'elu vil- ja.Kri', 'elu vilja.Kri'), updated_at = UTC_TIMESTAMP()
WHERE id = 144 AND document_id = 5 AND LOCATE(BINARY 'elu vil- ja.Kri', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ead vil- ja. Ke', 'ead vilja. Ke'), updated_at = UTC_TIMESTAMP()
WHERE id = 144 AND document_id = 5 AND LOCATE(BINARY 'ead vil- ja. Ke', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ead vil ja kee', 'ead vilja kee'), updated_at = UTC_TIMESTAMP()
WHERE id = 144 AND document_id = 5 AND LOCATE(BINARY 'ead vil ja kee', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'elu vil ja kri', 'elu vilja kri'), updated_at = UTC_TIMESTAMP()
WHERE id = 144 AND document_id = 5 AND LOCATE(BINARY 'elu vil ja kri', BINARY search_text) > 0;

-- 1969/20 ISSANDA ABINÕUD
UPDATE chapters SET body = REPLACE(body, 'teadis, et pühakiri', 'teadis, et Pühakiri'), updated_at = UTC_TIMESTAMP()
WHERE id = 145 AND document_id = 5 AND LOCATE(BINARY 'teadis, et pühakiri', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'Kui pühakiri annab', 'Kui Pühakiri annab'), updated_at = UTC_TIMESTAMP()
WHERE id = 145 AND document_id = 5 AND LOCATE(BINARY 'Kui pühakiri annab', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'bes 35- aastane. - ', 'bes 35-aastane. - '), updated_at = UTC_TIMESTAMP()
WHERE id = 145 AND document_id = 5 AND LOCATE(BINARY 'bes 35- aastane. - ', BINARY body) > 0;

-- 1969/21 UUED OLUKORRAD
UPDATE chapters SET body = REPLACE(body, 'maailmasõ-<span class="page-mark" title="Lehekülg 179">179</span> ja järele', 'maailmasõja <span class="page-mark" title="Lehekülg 179">179</span> järele'), updated_at = UTC_TIMESTAMP()
WHERE id = 146 AND document_id = 5 AND LOCATE(BINARY 'maailmasõ-<span class="page-mark" title="Lehekülg 179">179</span> ja järele', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ese maailmasõ ja jär', 'ese maailmasõja jär'), updated_at = UTC_TIMESTAMP()
WHERE id = 146 AND document_id = 5 AND LOCATE(BINARY 'ese maailmasõ ja jär', BINARY search_text) > 0;

-- 1969/24 OHTLIK HÄBENEMINE
UPDATE chapters SET body = REPLACE(body, 'use kuuluta- ja, me', 'use kuulutaja, me'), updated_at = UTC_TIMESTAMP()
WHERE id = 149 AND document_id = 5 AND LOCATE(BINARY 'use kuuluta- ja, me', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ata kur- ja kaa', 'ata kurja kaa'), updated_at = UTC_TIMESTAMP()
WHERE id = 149 AND document_id = 5 AND LOCATE(BINARY 'ata kur- ja kaa', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'abielurikku- ja', 'abielurikkuja'), updated_at = UTC_TIMESTAMP()
WHERE id = 149 AND document_id = 5 AND LOCATE(BINARY 'abielurikku- ja', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'kuri:kurjade:kurjal:kurjast kuuld:kuuluta', 'kuri:kurja:kurjade:kurjal:kurjast'), updated_at = UTC_TIMESTAMP()
WHERE id = 149 AND document_id = 5 AND LOCATE(BINARY 'kuri:kurjade:kurjal:kurjast kuuld:kuuluta', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'abielurikku ja', 'abielurikkuja'), updated_at = UTC_TIMESTAMP()
WHERE id = 149 AND document_id = 5 AND LOCATE(BINARY 'abielurikku ja', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ata kur ja kaa', 'ata kurja kaa'), updated_at = UTC_TIMESTAMP()
WHERE id = 149 AND document_id = 5 AND LOCATE(BINARY 'ata kur ja kaa', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'use kuuluta ja mee', 'use kuulutaja mee'), updated_at = UTC_TIMESTAMP()
WHERE id = 149 AND document_id = 5 AND LOCATE(BINARY 'use kuuluta ja mee', BINARY search_text) > 0;

-- 1969/25 KASULIK KARTUS
UPDATE chapters SET body = REPLACE(body, 'oma sulased- ja kar', 'oma sulased ja kar'), updated_at = UTC_TIMESTAMP()
WHERE id = 150 AND document_id = 5 AND LOCATE(BINARY 'oma sulased- ja kar', BINARY body) > 0;

-- 1969/26 ISSAND MINU JA SINU VAHEL
UPDATE chapters SET body = REPLACE(body, 'käsib pühakiri', 'käsib Pühakiri'), updated_at = UTC_TIMESTAMP()
WHERE id = 151 AND document_id = 5 AND LOCATE(BINARY 'käsib pühakiri', BINARY body) > 0;

-- 1969/27 JUMALALE JUMALA KOHT!
UPDATE chapters SET body = REPLACE(body, 'su looja', 'su Looja'), updated_at = UTC_TIMESTAMP()
WHERE id = 152 AND document_id = 5 AND LOCATE(BINARY 'su looja', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'uue elu loojaks', 'uue elu Loojaks'), updated_at = UTC_TIMESTAMP()
WHERE id = 152 AND document_id = 5 AND LOCATE(BINARY 'uue elu loojaks', BINARY body) > 0;

-- 1969/29 "TEDA KUULAKE!"
UPDATE chapters SET body = REPLACE(body, 'inimese looja', 'inimese Looja'), updated_at = UTC_TIMESTAMP()
WHERE id = 154 AND document_id = 5 AND LOCATE(BINARY 'inimese looja', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, '28).Kuul- ja on ', '28).Kuulja on '), updated_at = UTC_TIMESTAMP()
WHERE id = 154 AND document_id = 5 AND LOCATE(BINARY '28).Kuul- ja on ', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' 28 kuul ja on ', ' 28 kuulja on '), updated_at = UTC_TIMESTAMP()
WHERE id = 154 AND document_id = 5 AND LOCATE(BINARY ' 28 kuul ja on ', BINARY search_text) > 0;

-- 1969/30 VASTUPIDAV USK
UPDATE chapters SET body = REPLACE(body, 'üks vahemees', 'üks Vahemees'), updated_at = UTC_TIMESTAMP()
WHERE id = 155 AND document_id = 5 AND LOCATE(BINARY 'üks vahemees', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ainsaks vahemeheks', 'ainsaks Vahemeheks'), updated_at = UTC_TIMESTAMP()
WHERE id = 155 AND document_id = 5 AND LOCATE(BINARY 'ainsaks vahemeheks', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'selle vahemehe kaotab', 'selle Vahemehe kaotab'), updated_at = UTC_TIMESTAMP()
WHERE id = 155 AND document_id = 5 AND LOCATE(BINARY 'selle vahemehe kaotab', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'uli eestkost- ja ja ', 'uli eestkostja ja '), updated_at = UTC_TIMESTAMP()
WHERE id = 155 AND document_id = 5 AND LOCATE(BINARY 'uli eestkost- ja ja ', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'uli eestkost ja ja ', 'uli eestkostja ja '), updated_at = UTC_TIMESTAMP()
WHERE id = 155 AND document_id = 5 AND LOCATE(BINARY 'uli eestkost ja ja ', BINARY search_text) > 0;

-- 1969/31 HIIOBI USU OHT
UPDATE chapters SET body = REPLACE(body, 'all oli- ja. Ig', 'all olija. Ig'), updated_at = UTC_TIMESTAMP()
WHERE id = 156 AND document_id = 5 AND LOCATE(BINARY 'all oli- ja. Ig', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'all oli ja iga', 'all olija iga'), updated_at = UTC_TIMESTAMP()
WHERE id = 156 AND document_id = 5 AND LOCATE(BINARY 'all oli ja iga', BINARY search_text) > 0;

-- 1969/32 JEESUS SAMAARIA KÜLAS
UPDATE chapters SET body = REPLACE(body, 'oli Pääst- ja iga', 'oli Päästja iga'), updated_at = UTC_TIMESTAMP()
WHERE id = 157 AND document_id = 5 AND LOCATE(BINARY 'oli Pääst- ja iga', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'hva esinda- ja las', 'hva esindaja las'), updated_at = UTC_TIMESTAMP()
WHERE id = 157 AND document_id = 5 AND LOCATE(BINARY 'hva esinda- ja las', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' esindama:esinda', ''), updated_at = UTC_TIMESTAMP()
WHERE id = 157 AND document_id = 5 AND LOCATE(BINARY ' esindama:esinda', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'hva esinda ja las', 'hva esindaja las'), updated_at = UTC_TIMESTAMP()
WHERE id = 157 AND document_id = 5 AND LOCATE(BINARY 'hva esinda ja las', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'oli pääst ja iga', 'oli päästja iga'), updated_at = UTC_TIMESTAMP()
WHERE id = 157 AND document_id = 5 AND LOCATE(BINARY 'oli pääst ja iga', BINARY search_text) > 0;

-- 1969/33 SURMA KASULIKUD KAASLASED
UPDATE chapters SET body = REPLACE(body, CHAR(13 USING utf8mb4), '')
WHERE id = 158 AND document_id = 5 AND LOCATE(CHAR(13 USING utf8mb4), body) > 0;
UPDATE chapters SET body = REPLACE(body, CONCAT('väär-<span class="page-mark" title="Lehekülg 283">283</span> - 203<span class="unsure" title="Ebakindel sõna">[?]</span> -</p>', CHAR(10 USING utf8mb4), '<p><em>Surma kasulikud kaaslased</em></p>', CHAR(10 USING utf8mb4), '<p>tusi õigesti'), 'väärtusi <span class="page-mark" title="Lehekülg 283">283</span> õigesti'), updated_at = UTC_TIMESTAMP()
WHERE id = 158 AND document_id = 5 AND LOCATE(BINARY CONCAT('väär-<span class="page-mark" title="Lehekülg 283">283</span> - 203<span class="unsure" title="Ebakindel sõna">[?]</span> -</p>', CHAR(10 USING utf8mb4), '<p><em>Surma kasulikud kaaslased</em></p>', CHAR(10 USING utf8mb4), '<p>tusi õigesti'), BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'kaaslane:kaaslased:kaaslaseks', 'kaaslane:kaaslaseks'), updated_at = UTC_TIMESTAMP()
WHERE id = 158 AND document_id = 5 AND LOCATE(BINARY 'kaaslane:kaaslased:kaaslaseks', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'väär 203 surma kasulikud kaaslased tusi', 'väärtusi'), updated_at = UTC_TIMESTAMP()
WHERE id = 158 AND document_id = 5 AND LOCATE(BINARY 'väär 203 surma kasulikud kaaslased tusi', BINARY search_text) > 0;

-- 1969/34 LÕIKUSPÜHAKS
UPDATE chapters SET body = REPLACE(body, 'ist leivavil- ja.Kõi', 'ist leivavilja.Kõi'), updated_at = UTC_TIMESTAMP()
WHERE id = 159 AND document_id = 5 AND LOCATE(BINARY 'ist leivavil- ja.Kõi', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ':leidub leivavõt', ':leidub leivavili:leivavilja leivavõt'), updated_at = UTC_TIMESTAMP()
WHERE id = 159 AND document_id = 5 AND LOCATE(BINARY ':leidub leivavõt', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ist leivavil ja kõi', 'ist leivavilja kõi'), updated_at = UTC_TIMESTAMP()
WHERE id = 159 AND document_id = 5 AND LOCATE(BINARY 'ist leivavil ja kõi', BINARY search_text) > 0;

-- 1969/35 "KEE ÜLES KAEV!"
UPDATE chapters SET body = REPLACE(body, 'ras va- ja vet', 'ras vaja vet'), updated_at = UTC_TIMESTAMP()
WHERE id = 160 AND document_id = 5 AND LOCATE(BINARY 'ras va- ja vet', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ukorras va ja vett ku', 'ukorras vaja vett ku'), updated_at = UTC_TIMESTAMP()
WHERE id = 160 AND document_id = 5 AND LOCATE(BINARY 'ukorras va ja vett ku', BINARY search_text) > 0;

-- 1969/36 "KUI KAUA..."
UPDATE chapters SET body = REPLACE(body, 'sa, jehoova,', 'sa, Jehoova,'), updated_at = UTC_TIMESTAMP()
WHERE id = 161 AND document_id = 5 AND LOCATE(BINARY 'sa, jehoova,', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'm>. Va- ja on ', 'm>. Vaja on '), updated_at = UTC_TIMESTAMP()
WHERE id = 161 AND document_id = 5 AND LOCATE(BINARY 'm>. Va- ja on ', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' paluda va ja on appi', ' paluda vaja on appi'), updated_at = UTC_TIMESTAMP()
WHERE id = 161 AND document_id = 5 AND LOCATE(BINARY ' paluda va ja on appi', BINARY search_text) > 0;

-- 1969/37 ISSANDA VÄIKE KARI
UPDATE chapters SET body = REPLACE(body, 'kui ainsat päästjat', 'kui ainsat Päästjat'), updated_at = UTC_TIMESTAMP()
WHERE id = 162 AND document_id = 5 AND LOCATE(BINARY 'kui ainsat päästjat', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'oma lunastajaks', 'oma Lunastajaks'), updated_at = UTC_TIMESTAMP()
WHERE id = 162 AND document_id = 5 AND LOCATE(BINARY 'oma lunastajaks', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'nda kar- ja tõe', 'nda karja tõe'), updated_at = UTC_TIMESTAMP()
WHERE id = 162 AND document_id = 5 AND LOCATE(BINARY 'nda kar- ja tõe', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'hoolitse-</em> <em>ja', 'hoolitseja'), updated_at = UTC_TIMESTAMP()
WHERE id = 162 AND document_id = 5 AND LOCATE(BINARY 'hoolitse-</em> <em>ja', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'hoolitsema:hoolitse ', ''), updated_at = UTC_TIMESTAMP()
WHERE id = 162 AND document_id = 5 AND LOCATE(BINARY 'hoolitsema:hoolitse ', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'sil hoolitse ja nei', 'sil hoolitseja nei'), updated_at = UTC_TIMESTAMP()
WHERE id = 162 AND document_id = 5 AND LOCATE(BINARY 'sil hoolitse ja nei', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'nda kar ja tõe', 'nda karja tõe'), updated_at = UTC_TIMESTAMP()
WHERE id = 162 AND document_id = 5 AND LOCATE(BINARY 'nda kar ja tõe', BINARY search_text) > 0;

-- 1969/40 KURBUSETA MAAILM
UPDATE chapters SET body = REPLACE(body, 'kui mõrs- ja, ka', 'kui mõrsja, ka'), updated_at = UTC_TIMESTAMP()
WHERE id = 165 AND document_id = 5 AND LOCATE(BINARY 'kui mõrs- ja, ka', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'seb kas- või mõt', 'seb kasvõi mõt'), updated_at = UTC_TIMESTAMP()
WHERE id = 165 AND document_id = 5 AND LOCATE(BINARY 'seb kas- või mõt', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'seb kas või mõt', 'seb kasvõi mõt'), updated_at = UTC_TIMESTAMP()
WHERE id = 165 AND document_id = 5 AND LOCATE(BINARY 'seb kas või mõt', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'kui mõrs ja kau', 'kui mõrsja kau'), updated_at = UTC_TIMESTAMP()
WHERE id = 165 AND document_id = 5 AND LOCATE(BINARY 'kui mõrs ja kau', BINARY search_text) > 0;

-- 1969/44 "SÕNA SAI LIHAKS"
UPDATE chapters SET body = REPLACE(body, 'nud Po- ja au,', 'nud Poja au,'), updated_at = UTC_TIMESTAMP()
WHERE id = 169 AND document_id = 5 AND LOCATE(BINARY 'nud Po- ja au,', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ündinud po ja au täis', 'ündinud poja au täis'), updated_at = UTC_TIMESTAMP()
WHERE id = 169 AND document_id = 5 AND LOCATE(BINARY 'ündinud po ja au täis', BINARY search_text) > 0;

-- 1969/46 MAAILMA NÄGU KAOB
UPDATE chapters SET body = REPLACE(body, 'nud 70- aastased või', 'nud 70-aastased või'), updated_at = UTC_TIMESTAMP()
WHERE id = 171 AND document_id = 5 AND LOCATE(BINARY 'nud 70- aastased või', BINARY body) > 0;

-- 1970/1 KÕIGES ESIMENE.
UPDATE chapters SET body = REPLACE(body, 'ile kir- ja, mi', 'ile kirja, mi'), updated_at = UTC_TIMESTAMP()
WHERE id = 172 AND document_id = 6 AND LOCATE(BINARY 'ile kir- ja, mi', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'kinkida kirjutam', 'kinkida kiri:kirja kirjutam'), updated_at = UTC_TIMESTAMP()
WHERE id = 172 AND document_id = 6 AND LOCATE(BINARY 'kinkida kirjutam', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ile kir ja mil', 'ile kirja mil'), updated_at = UTC_TIMESTAMP()
WHERE id = 172 AND document_id = 6 AND LOCATE(BINARY 'ile kir ja mil', BINARY search_text) > 0;

-- 1970/2 "NÖUDKE OMA PÄÄSTET!"
UPDATE chapters SET body = REPLACE(body, 'käskis pühakiri', 'käskis Pühakiri'), updated_at = UTC_TIMESTAMP()
WHERE id = 173 AND document_id = 6 AND LOCATE(BINARY 'käskis pühakiri', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, ' on va- ja nõu', ' on vaja nõu'), updated_at = UTC_TIMESTAMP()
WHERE id = 173 AND document_id = 6 AND LOCATE(BINARY ' on va- ja nõu', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'tida on va ja nõuda o', 'tida on vaja nõuda o'), updated_at = UTC_TIMESTAMP()
WHERE id = 173 AND document_id = 6 AND LOCATE(BINARY 'tida on va ja nõuda o', BINARY search_text) > 0;

-- 1970/4 PÖÖRDEPUNKT MOOSESE TÖÖS.
UPDATE chapters SET body = REPLACE(body, 'ammutuntud pühakirja salm', 'ammutuntud Pühakirja salm'), updated_at = UTC_TIMESTAMP()
WHERE id = 175 AND document_id = 6 AND LOCATE(BINARY 'ammutuntud pühakirja salm', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'est väl- ja ja ', 'est välja ja '), updated_at = UTC_TIMESTAMP()
WHERE id = 175 AND document_id = 6 AND LOCATE(BINARY 'est väl- ja ja ', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'est väl ja ja ', 'est välja ja '), updated_at = UTC_TIMESTAMP()
WHERE id = 175 AND document_id = 6 AND LOCATE(BINARY 'est väl ja ja ', BINARY search_text) > 0;

-- 1970/7 MIDA ARVATA JEESUSEST?
UPDATE chapters SET body = REPLACE(body, 'ust va- ja. Ta', 'ust vaja. Ta'), updated_at = UTC_TIMESTAMP()
WHERE id = 178 AND document_id = 6 AND LOCATE(BINARY 'ust va- ja. Ta', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'jeesust va ja ta tund', 'jeesust vaja ta tund'), updated_at = UTC_TIMESTAMP()
WHERE id = 178 AND document_id = 6 AND LOCATE(BINARY 'jeesust va ja ta tund', BINARY search_text) > 0;

-- 1970/8 MEELEPARANDUS PUUDUJÄÄGIGA.
UPDATE chapters SET body = REPLACE(body, 'ole va- ja ena', 'ole vaja ena'), updated_at = UTC_TIMESTAMP()
WHERE id = 179 AND document_id = 6 AND LOCATE(BINARY 'ole va- ja ena', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'il pole va ja enam jä', 'il pole vaja enam jä'), updated_at = UTC_TIMESTAMP()
WHERE id = 179 AND document_id = 6 AND LOCATE(BINARY 'il pole va ja enam jä', BINARY search_text) > 0;

-- 1970/9 POOLEL TEEL.
UPDATE chapters SET body = REPLACE(body, 'pühakirja tundjaks', 'Pühakirja tundjaks'), updated_at = UTC_TIMESTAMP()
WHERE id = 180 AND document_id = 6 AND LOCATE(BINARY 'pühakirja tundjaks', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'uus õpeta- ja vää', 'uus õpetaja vää'), updated_at = UTC_TIMESTAMP()
WHERE id = 180 AND document_id = 6 AND LOCATE(BINARY 'uus õpeta- ja vää', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'agu kirjatund- ja. Võ', 'agu kirjatundja. Võ'), updated_at = UTC_TIMESTAMP()
WHERE id = 180 AND document_id = 6 AND LOCATE(BINARY 'agu kirjatund- ja. Võ', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'õpetama:õpeta ', ''), updated_at = UTC_TIMESTAMP()
WHERE id = 180 AND document_id = 6 AND LOCATE(BINARY 'õpetama:õpeta ', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'agu kirjatund ja või', 'agu kirjatundja või'), updated_at = UTC_TIMESTAMP()
WHERE id = 180 AND document_id = 6 AND LOCATE(BINARY 'agu kirjatund ja või', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'uus õpeta ja vää', 'uus õpetaja vää'), updated_at = UTC_TIMESTAMP()
WHERE id = 180 AND document_id = 6 AND LOCATE(BINARY 'uus õpeta ja vää', BINARY search_text) > 0;

-- 1970/14 TULEVASE ELU LOOTUSE MÖJU.
UPDATE chapters SET body = REPLACE(body, 'on ainus vahemees', 'on ainus Vahemees'), updated_at = UTC_TIMESTAMP()
WHERE id = 185 AND document_id = 6 AND LOCATE(BINARY 'on ainus vahemees', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, ' ei va- ja oma', ' ei vaja oma'), updated_at = UTC_TIMESTAMP()
WHERE id = 185 AND document_id = 6 AND LOCATE(BINARY ' ei va- ja oma', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'vajama:vajab:vajame', 'vajama:vaja:vajab:vajame'), updated_at = UTC_TIMESTAMP()
WHERE id = 185 AND document_id = 6 AND LOCATE(BINARY 'vajama:vajab:vajame', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'meie ei va ja oma lun', 'meie ei vaja oma lun'), updated_at = UTC_TIMESTAMP()
WHERE id = 185 AND document_id = 6 AND LOCATE(BINARY 'meie ei va ja oma lun', BINARY search_text) > 0;

-- 1970/15 SUUR ÜLESANNE VÄIKESTELE INIMESTELE
UPDATE chapters SET body = REPLACE(body, 'su lunastaja', 'su Lunastaja'), updated_at = UTC_TIMESTAMP()
WHERE id = 186 AND document_id = 6 AND LOCATE(BINARY 'su lunastaja', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'lunasta-</em> <em>ja', 'Lunastaja'), updated_at = UTC_TIMESTAMP()
WHERE id = 186 AND document_id = 6 AND LOCATE(BINARY 'lunasta-</em> <em>ja', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'lunastama:lunasta:lunastada:lunastatud', 'lunastama:lunastada:lunastatud'), updated_at = UTC_TIMESTAMP()
WHERE id = 186 AND document_id = 6 AND LOCATE(BINARY 'lunastama:lunasta:lunastada:lunastatud', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' su lunasta ja usk', ' su lunastaja usk'), updated_at = UTC_TIMESTAMP()
WHERE id = 186 AND document_id = 6 AND LOCATE(BINARY ' su lunasta ja usk', BINARY search_text) > 0;

-- 1970/19 KRISTUSE TUNNISTAMINE
UPDATE chapters SET body = REPLACE(body, 'aja väl- ja min', 'aja välja min'), updated_at = UTC_TIMESTAMP()
WHERE id = 190 AND document_id = 6 AND LOCATE(BINARY 'aja väl- ja min', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'aja väl ja min', 'aja välja min'), updated_at = UTC_TIMESTAMP()
WHERE id = 190 AND document_id = 6 AND LOCATE(BINARY 'aja väl ja min', BINARY search_text) > 0;

-- 1970/21 "KAS NEED LUUD PEAKSID SAAMA ELAVAKS?"
UPDATE chapters SET body = REPLACE(body, 'Jumala vaim võib', 'Jumala Vaim võib'), updated_at = UTC_TIMESTAMP()
WHERE id = 192 AND document_id = 6 AND LOCATE(BINARY 'Jumala vaim võib', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'mus väl- ja nin', 'mus välja nin'), updated_at = UTC_TIMESTAMP()
WHERE id = 192 AND document_id = 6 AND LOCATE(BINARY 'mus väl- ja nin', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'mus väl ja nin', 'mus välja nin'), updated_at = UTC_TIMESTAMP()
WHERE id = 192 AND document_id = 6 AND LOCATE(BINARY 'mus väl ja nin', BINARY search_text) > 0;

-- 1970/24 VÄÄRTUSTE SUUR ÜMBERHINDAMINE.
UPDATE chapters SET body = REPLACE(body, 'elt põh- ja poo', 'elt põhja poo'), updated_at = UTC_TIMESTAMP()
WHERE id = 195 AND document_id = 6 AND LOCATE(BINARY 'elt põh- ja poo', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'obi po- ja õig', 'obi poja õig'), updated_at = UTC_TIMESTAMP()
WHERE id = 195 AND document_id = 6 AND LOCATE(BINARY 'obi po- ja õig', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'äästmist põhjatä', 'äästmist põhi:põhja põhjatä'), updated_at = UTC_TIMESTAMP()
WHERE id = 195 AND document_id = 6 AND LOCATE(BINARY 'äästmist põhjatä', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'piirdub purunemi', 'piirdub poeg:poja purunemi'), updated_at = UTC_TIMESTAMP()
WHERE id = 195 AND document_id = 6 AND LOCATE(BINARY 'piirdub purunemi', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'jaakobi po ja õigus o', 'jaakobi poja õigus o'), updated_at = UTC_TIMESTAMP()
WHERE id = 195 AND document_id = 6 AND LOCATE(BINARY 'jaakobi po ja õigus o', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'elt põh ja poo', 'elt põhja poo'), updated_at = UTC_TIMESTAMP()
WHERE id = 195 AND document_id = 6 AND LOCATE(BINARY 'elt põh ja poo', BINARY search_text) > 0;

-- 1970/26 "ET MA TUNNEKSIN ÄRA TEMA".
UPDATE chapters SET body = REPLACE(body, 'ipi kir- ja, mi', 'ipi kirja, mi'), updated_at = UTC_TIMESTAMP()
WHERE id = 197 AND document_id = 6 AND LOCATE(BINARY 'ipi kir- ja, mi', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'kellega kirjutam', 'kellega kiri:kirja kirjutam'), updated_at = UTC_TIMESTAMP()
WHERE id = 197 AND document_id = 6 AND LOCATE(BINARY 'kellega kirjutam', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ipi kir ja mil', 'ipi kirja mil'), updated_at = UTC_TIMESTAMP()
WHERE id = 197 AND document_id = 6 AND LOCATE(BINARY 'ipi kir ja mil', BINARY search_text) > 0;

-- 1970/30 PÜÜDLIK USKLIK
UPDATE chapters SET body = REPLACE(body, 'võidujooks- ja', 'võidujooksja'), updated_at = UTC_TIMESTAMP()
WHERE id = 201 AND document_id = 6 AND LOCATE(BINARY 'võidujooks- ja', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ipi kir- ja loe', 'ipi kirja loe'), updated_at = UTC_TIMESTAMP()
WHERE id = 201 AND document_id = 6 AND LOCATE(BINARY 'ipi kir- ja loe', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'a:kiida kirjutam', 'a:kiida kiri:kirja kirjutam'), updated_at = UTC_TIMESTAMP()
WHERE id = 201 AND document_id = 6 AND LOCATE(BINARY 'a:kiida kirjutam', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ipi kir ja loe', 'ipi kirja loe'), updated_at = UTC_TIMESTAMP()
WHERE id = 201 AND document_id = 6 AND LOCATE(BINARY 'ipi kir ja loe', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'kas võidujooks ja ega', 'kas võidujooksja ega'), updated_at = UTC_TIMESTAMP()
WHERE id = 201 AND document_id = 6 AND LOCATE(BINARY 'kas võidujooks ja ega', BINARY search_text) > 0;

-- 1970/31 TÄIUSLIKKUSEST
UPDATE chapters SET body = REPLACE(body, 'ose kir- ja 7.p', 'ose kirja 7.p'), updated_at = UTC_TIMESTAMP()
WHERE id = 202 AND document_id = 6 AND LOCATE(BINARY 'ose kir- ja 7.p', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ose kir ja 7 p', 'ose kirja 7 p'), updated_at = UTC_TIMESTAMP()
WHERE id = 202 AND document_id = 6 AND LOCATE(BINARY 'ose kir ja 7 p', BINARY search_text) > 0;

-- 1970/34 VARN SEINAS
UPDATE chapters SET body = REPLACE(body, 'del poolda- ja. Si', 'del pooldaja. Si'), updated_at = UTC_TIMESTAMP()
WHERE id = 205 AND document_id = 6 AND LOCATE(BINARY 'del poolda- ja. Si', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'pooldama:poolda ', ''), updated_at = UTC_TIMESTAMP()
WHERE id = 205 AND document_id = 6 AND LOCATE(BINARY 'pooldama:poolda ', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'del poolda ja sii', 'del pooldaja sii'), updated_at = UTC_TIMESTAMP()
WHERE id = 205 AND document_id = 6 AND LOCATE(BINARY 'del poolda ja sii', BINARY search_text) > 0;

-- 1970/37 JAAKOBI SURM
UPDATE chapters SET body = REPLACE(body, 'vaja vahemeest Jumala', 'vaja Vahemeest Jumala'), updated_at = UTC_TIMESTAMP()
WHERE id = 208 AND document_id = 6 AND LOCATE(BINARY 'vaja vahemeest Jumala', BINARY body) > 0;

-- 1970/40 "TEIE LEIATE LAPSE"
UPDATE chapters SET body = REPLACE(body, 'Jumalast tulnud päästjat', 'Jumalast tulnud Päästjat'), updated_at = UTC_TIMESTAMP()
WHERE id = 211 AND document_id = 6 AND LOCATE(BINARY 'Jumalast tulnud päästjat', BINARY body) > 0;

-- 1970/42 MEELEVALD SAADA LAPSEKS
UPDATE chapters SET body = REPLACE(body, 'nud po- ja või', 'nud poja või'), updated_at = UTC_TIMESTAMP()
WHERE id = 213 AND document_id = 6 AND LOCATE(BINARY 'nud po- ja või', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'poeedid puhastam', 'poeedid poeg:poja puhastam'), updated_at = UTC_TIMESTAMP()
WHERE id = 213 AND document_id = 6 AND LOCATE(BINARY 'poeedid puhastam', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' viinud po ja või tüt', ' viinud poja või tüt'), updated_at = UTC_TIMESTAMP()
WHERE id = 213 AND document_id = 6 AND LOCATE(BINARY ' viinud po ja või tüt', BINARY search_text) > 0;

-- 1971/1 JUMALA SILMA ALL
UPDATE chapters SET body = REPLACE(body, 'gid kur- ja Jeh', 'gid kurja Jeh'), updated_at = UTC_TIMESTAMP()
WHERE id = 214 AND document_id = 7 AND LOCATE(BINARY 'gid kur- ja Jeh', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'gid kur ja jeh', 'gid kurja jeh'), updated_at = UTC_TIMESTAMP()
WHERE id = 214 AND document_id = 7 AND LOCATE(BINARY 'gid kur ja jeh', BINARY search_text) > 0;

-- 1971/3 Joh. 7,37-39.
UPDATE chapters SET body = REPLACE(body, 'teised pühakir- ja osad', 'teised Pühakir- ja osad'), updated_at = UTC_TIMESTAMP()
WHERE id = 216 AND document_id = 7 AND LOCATE(BINARY 'teised pühakir- ja osad', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'nud väl- ja tei', 'nud välja tei'), updated_at = UTC_TIMESTAMP()
WHERE id = 216 AND document_id = 7 AND LOCATE(BINARY 'nud väl- ja tei', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'va-</em> <em>ja', 'vaja'), updated_at = UTC_TIMESTAMP()
WHERE id = 216 AND document_id = 7 AND LOCATE(BINARY 'va-</em> <em>ja', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'sed Pühakir- ja osa', 'sed Pühakirja osa'), updated_at = UTC_TIMESTAMP()
WHERE id = 216 AND document_id = 7 AND LOCATE(BINARY 'sed Pühakir- ja osa', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ema kir- ja pos', 'ema kirja pos'), updated_at = UTC_TIMESTAMP()
WHERE id = 216 AND document_id = 7 AND LOCATE(BINARY 'ema kir- ja pos', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'dumisest rahulda', 'dumisest pühakiri:pühakirja rahulda'), updated_at = UTC_TIMESTAMP()
WHERE id = 216 AND document_id = 7 AND LOCATE(BINARY 'dumisest rahulda', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ':kellel kirjutam', ':kellel kiri:kirja kirjutam'), updated_at = UTC_TIMESTAMP()
WHERE id = 216 AND document_id = 7 AND LOCATE(BINARY ':kellel kirjutam', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ema kir ja pos', 'ema kirja pos'), updated_at = UTC_TIMESTAMP()
WHERE id = 216 AND document_id = 7 AND LOCATE(BINARY 'ema kir ja pos', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'sed pühakir ja osa', 'sed pühakirja osa'), updated_at = UTC_TIMESTAMP()
WHERE id = 216 AND document_id = 7 AND LOCATE(BINARY 'sed pühakir ja osa', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'meil on va ja teha hi', 'meil on vaja teha hi'), updated_at = UTC_TIMESTAMP()
WHERE id = 216 AND document_id = 7 AND LOCATE(BINARY 'meil on va ja teha hi', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'nud väl ja tei', 'nud välja tei'), updated_at = UTC_TIMESTAMP()
WHERE id = 216 AND document_id = 7 AND LOCATE(BINARY 'nud väl ja tei', BINARY search_text) > 0;

-- 1971/4 "ÜKSNES"
UPDATE chapters SET body = REPLACE(body, 'isiklikkude pattude lunastaja', 'isiklikkude pattude Lunastaja'), updated_at = UTC_TIMESTAMP()
WHERE id = 217 AND document_id = 7 AND LOCATE(BINARY 'isiklikkude pattude lunastaja', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ati võit- ja nin', 'ati võitja nin'), updated_at = UTC_TIMESTAMP()
WHERE id = 217 AND document_id = 7 AND LOCATE(BINARY 'ati võit- ja nin', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ati võit ja nin', 'ati võitja nin'), updated_at = UTC_TIMESTAMP()
WHERE id = 217 AND document_id = 7 AND LOCATE(BINARY 'ati võit ja nin', BINARY search_text) > 0;

-- 1971/5 JUMALA IME LEEVI ELUS
UPDATE chapters SET body = REPLACE(body, 'psalmide ja pühakirja', 'psalmide ja Pühakirja'), updated_at = UTC_TIMESTAMP()
WHERE id = 218 AND document_id = 7 AND LOCATE(BINARY 'psalmide ja pühakirja', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'oob maj- ja uue', 'oob majja uue'), updated_at = UTC_TIMESTAMP()
WHERE id = 218 AND document_id = 7 AND LOCATE(BINARY 'oob maj- ja uue', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'vad maj- ja pag', 'vad majja pag'), updated_at = UTC_TIMESTAMP()
WHERE id = 218 AND document_id = 7 AND LOCATE(BINARY 'vad maj- ja pag', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'e:maise mees:meh', 'e:maise maja:majja mees:meh'), updated_at = UTC_TIMESTAMP()
WHERE id = 218 AND document_id = 7 AND LOCATE(BINARY 'e:maise mees:meh', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'vad maj ja pag', 'vad majja pag'), updated_at = UTC_TIMESTAMP()
WHERE id = 218 AND document_id = 7 AND LOCATE(BINARY 'vad maj ja pag', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'oob maj ja uue', 'oob majja uue'), updated_at = UTC_TIMESTAMP()
WHERE id = 218 AND document_id = 7 AND LOCATE(BINARY 'oob maj ja uue', BINARY search_text) > 0;

-- 1971/6 AINUS AEGADE TAGATIS
UPDATE chapters SET body = REPLACE(body, 'alt Jesa- ja sõn', 'alt Jesaja sõn'), updated_at = UTC_TIMESTAMP()
WHERE id = 219 AND document_id = 7 AND LOCATE(BINARY 'alt Jesa- ja sõn', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'nga kir- ja tem', 'nga kirja tem'), updated_at = UTC_TIMESTAMP()
WHERE id = 219 AND document_id = 7 AND LOCATE(BINARY 'nga kir- ja tem', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'nga kir ja tem', 'nga kirja tem'), updated_at = UTC_TIMESTAMP()
WHERE id = 219 AND document_id = 7 AND LOCATE(BINARY 'nga kir ja tem', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'alt jesa ja sõn', 'alt jesaja sõn'), updated_at = UTC_TIMESTAMP()
WHERE id = 219 AND document_id = 7 AND LOCATE(BINARY 'alt jesa ja sõn', BINARY search_text) > 0;

-- 1971/7 "SEDAMAID"
UPDATE chapters SET body = REPLACE(body, ' ta usalda-s Jum', ' ta usaldas Jum'), updated_at = UTC_TIMESTAMP()
WHERE id = 220 AND document_id = 7 AND LOCATE(BINARY ' ta usalda-s Jum', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'aks usaldama:usalda usk', 'aks usaldama:usaldas usk'), updated_at = UTC_TIMESTAMP()
WHERE id = 220 AND document_id = 7 AND LOCATE(BINARY 'aks usaldama:usalda usk', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' ta usalda s jum', ' ta usaldas jum'), updated_at = UTC_TIMESTAMP()
WHERE id = 220 AND document_id = 7 AND LOCATE(BINARY ' ta usalda s jum', BINARY search_text) > 0;

-- 1971/8 ELUVEEJÕGI
UPDATE chapters SET body = REPLACE(body, 'Jumala vaimuga', 'Jumala Vaimuga'), updated_at = UTC_TIMESTAMP()
WHERE id = 221 AND document_id = 7 AND LOCATE(BINARY 'Jumala vaimuga', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, ' on Jumala-st usk', ' on Jumalast usk'), updated_at = UTC_TIMESTAMP()
WHERE id = 221 AND document_id = 7 AND LOCATE(BINARY ' on Jumala-st usk', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' on jumala st usk', ' on jumalast usk'), updated_at = UTC_TIMESTAMP()
WHERE id = 221 AND document_id = 7 AND LOCATE(BINARY ' on jumala st usk', BINARY search_text) > 0;

-- 1971/9 ELUVEEJÕGI (2)
UPDATE chapters SET body = REPLACE(body, 'kes 50- aastaseks saa', 'kes 50-aastaseks saa'), updated_at = UTC_TIMESTAMP()
WHERE id = 222 AND document_id = 7 AND LOCATE(BINARY 'kes 50- aastaseks saa', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'med võtava-d vet', 'med võtavad vet'), updated_at = UTC_TIMESTAMP()
WHERE id = 222 AND document_id = 7 AND LOCATE(BINARY 'med võtava-d vet', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'med võtava d vet', 'med võtavad vet'), updated_at = UTC_TIMESTAMP()
WHERE id = 222 AND document_id = 7 AND LOCATE(BINARY 'med võtava d vet', BINARY search_text) > 0;

-- 1971/12 "KIIDETUD OLGU KUNINGAS!"
UPDATE chapters SET body = REPLACE(body, 'oma Po- ja ja ', 'oma Poja ja '), updated_at = UTC_TIMESTAMP()
WHERE id = 225 AND document_id = 7 AND LOCATE(BINARY 'oma Po- ja ja ', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'pistnud puusepat', 'pistnud poeg:poja puusepat'), updated_at = UTC_TIMESTAMP()
WHERE id = 225 AND document_id = 7 AND LOCATE(BINARY 'pistnud puusepat', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'mal oma po ja ja inim', 'mal oma poja ja inim'), updated_at = UTC_TIMESTAMP()
WHERE id = 225 AND document_id = 7 AND LOCATE(BINARY 'mal oma po ja ja inim', BINARY search_text) > 0;

-- 1971/15 UUS ELU
UPDATE chapters SET body = REPLACE(body, 'sid põh- ja poo', 'sid põhja poo'), updated_at = UTC_TIMESTAMP()
WHERE id = 228 AND document_id = 7 AND LOCATE(BINARY 'sid põh- ja poo', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ma. Kaasa-jal tah', 'ma. Kaasajal tah'), updated_at = UTC_TIMESTAMP()
WHERE id = 228 AND document_id = 7 AND LOCATE(BINARY 'ma. Kaasa-jal tah', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'sid põhi:põhjas pöö', 'sid põhi:põhja:põhjas pöö'), updated_at = UTC_TIMESTAMP()
WHERE id = 228 AND document_id = 7 AND LOCATE(BINARY 'sid põhi:põhjas pöö', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'tma kaasa jal tah', 'tma kaasajal tah'), updated_at = UTC_TIMESTAMP()
WHERE id = 228 AND document_id = 7 AND LOCATE(BINARY 'tma kaasa jal tah', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'sid põh ja poo', 'sid põhja poo'), updated_at = UTC_TIMESTAMP()
WHERE id = 228 AND document_id = 7 AND LOCATE(BINARY 'sid põh ja poo', BINARY search_text) > 0;

-- 1971/16 REBEKA EMAARMASTUS
UPDATE chapters SET body = REPLACE(body, 'kas vil- ja, mi', 'kas vilja, mi'), updated_at = UTC_TIMESTAMP()
WHERE id = 229 AND document_id = 7 AND LOCATE(BINARY 'kas vil- ja, mi', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ruu a-bikaasa usa', 'ruu abikaasa usa'), updated_at = UTC_TIMESTAMP()
WHERE id = 229 AND document_id = 7 AND LOCATE(BINARY 'ruu a-bikaasa usa', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'eks korra-ta tem', 'eks korrata tem'), updated_at = UTC_TIMESTAMP()
WHERE id = 229 AND document_id = 7 AND LOCATE(BINARY 'eks korra-ta tem', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'imastel väli:väl', 'imastel vili:vilja väli:väl'), updated_at = UTC_TIMESTAMP()
WHERE id = 229 AND document_id = 7 AND LOCATE(BINARY 'imastel väli:väl', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'use kord:korra kor', 'use kordama:korrata kor'), updated_at = UTC_TIMESTAMP()
WHERE id = 229 AND document_id = 7 AND LOCATE(BINARY 'use kord:korra kor', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'eks korra ta tem', 'eks korrata tem'), updated_at = UTC_TIMESTAMP()
WHERE id = 229 AND document_id = 7 AND LOCATE(BINARY 'eks korra ta tem', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'kas vil ja mid', 'kas vilja mid'), updated_at = UTC_TIMESTAMP()
WHERE id = 229 AND document_id = 7 AND LOCATE(BINARY 'kas vil ja mid', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ruu a bikaasa usa', 'ruu abikaasa usa'), updated_at = UTC_TIMESTAMP()
WHERE id = 229 AND document_id = 7 AND LOCATE(BINARY 'ruu a bikaasa usa', BINARY search_text) > 0;

-- 1971/19 JUMALA VAIM JA INIMENE
UPDATE chapters SET body = REPLACE(body, ' ja kur- ja suh', ' ja kurja suh'), updated_at = UTC_TIMESTAMP()
WHERE id = 232 AND document_id = 7 AND LOCATE(BINARY ' ja kur- ja suh', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'nud kuri:kurjad kus', 'nud kuri:kurja:kurjad kus'), updated_at = UTC_TIMESTAMP()
WHERE id = 232 AND document_id = 7 AND LOCATE(BINARY 'nud kuri:kurjad kus', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' ja kur ja suh', ' ja kurja suh'), updated_at = UTC_TIMESTAMP()
WHERE id = 232 AND document_id = 7 AND LOCATE(BINARY ' ja kur ja suh', BINARY search_text) > 0;

-- 1971/20 LOTI PÄÄSTMINE
UPDATE chapters SET body = REPLACE(body, CHAR(13 USING utf8mb4), '')
WHERE id = 233 AND document_id = 7 AND LOCATE(CHAR(13 USING utf8mb4), body) > 0;
UPDATE chapters SET body = REPLACE(body, CONCAT('üsna <span class="page-mark" title="Lehekülg 168">168</span> - 168<span class="unsure" title="Ebakindel sõna">[?]</span> -</p>', CHAR(10 USING utf8mb4), '<p><em>Loti päästmine</em></p>', CHAR(10 USING utf8mb4), '<p>tavaline'), 'üsna <span class="page-mark" title="Lehekülg 168">168</span> tavaline'), updated_at = UTC_TIMESTAMP()
WHERE id = 233 AND document_id = 7 AND LOCATE(BINARY CONCAT('üsna <span class="page-mark" title="Lehekülg 168">168</span> - 168<span class="unsure" title="Ebakindel sõna">[?]</span> -</p>', CHAR(10 USING utf8mb4), '<p><em>Loti päästmine</em></p>', CHAR(10 USING utf8mb4), '<p>tavaline'), BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' 168 loti päästmine', ''), updated_at = UTC_TIMESTAMP()
WHERE id = 233 AND document_id = 7 AND LOCATE(BINARY ' 168 loti päästmine', BINARY search_text) > 0;

-- 1971/21 HUKKUMINE ÕIGEL TEEL
UPDATE chapters SET body = REPLACE(body, 'naise-</em> <em>ja', 'naise ja'), updated_at = UTC_TIMESTAMP()
WHERE id = 234 AND document_id = 7 AND LOCATE(BINARY 'naise-</em> <em>ja', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'kes alusta-sid kor', 'kes alustasid kor'), updated_at = UTC_TIMESTAMP()
WHERE id = 234 AND document_id = 7 AND LOCATE(BINARY 'kes alusta-sid kor', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ume alustama:alusta and', 'ume alustama:alustasid and'), updated_at = UTC_TIMESTAMP()
WHERE id = 234 AND document_id = 7 AND LOCATE(BINARY 'ume alustama:alusta and', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'kes alusta sid kor', 'kes alustasid kor'), updated_at = UTC_TIMESTAMP()
WHERE id = 234 AND document_id = 7 AND LOCATE(BINARY 'kes alusta sid kor', BINARY search_text) > 0;

-- 1971/22 KIVID VAIMULIKUKS KOJAKS
UPDATE chapters SET body = REPLACE(body, 'nanevad na-d ikka al', 'nanevad nad ikka al'), updated_at = UTC_TIMESTAMP()
WHERE id = 235 AND document_id = 7 AND LOCATE(BINARY 'nanevad na-d ikka al', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'oht Juma-la koj', 'oht Jumala koj'), updated_at = UTC_TIMESTAMP()
WHERE id = 235 AND document_id = 7 AND LOCATE(BINARY 'oht Juma-la koj', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'est nähtava-s kog', 'est nähtavas kog'), updated_at = UTC_TIMESTAMP()
WHERE id = 235 AND document_id = 7 AND LOCATE(BINARY 'est nähtava-s kog', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'est nähtava s kog', 'est nähtavas kog'), updated_at = UTC_TIMESTAMP()
WHERE id = 235 AND document_id = 7 AND LOCATE(BINARY 'est nähtava s kog', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'oht juma la koj', 'oht jumala koj'), updated_at = UTC_TIMESTAMP()
WHERE id = 235 AND document_id = 7 AND LOCATE(BINARY 'oht juma la koj', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'nanevad na d ikka al', 'nanevad nad ikka al'), updated_at = UTC_TIMESTAMP()
WHERE id = 235 AND document_id = 7 AND LOCATE(BINARY 'nanevad na d ikka al', BINARY search_text) > 0;

-- 1971/23 USUELU EESMÄRK
UPDATE chapters SET body = REPLACE(body, 'ele,kir- ja tei', 'ele,kirja tei'), updated_at = UTC_TIMESTAMP()
WHERE id = 236 AND document_id = 7 AND LOCATE(BINARY 'ele,kir- ja tei', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'use kas- või Pii', 'use kasvõi Pii'), updated_at = UTC_TIMESTAMP()
WHERE id = 236 AND document_id = 7 AND LOCATE(BINARY 'use kas- või Pii', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ärgita. Ka-s võiksim', 'ärgita. Kas võiksim'), updated_at = UTC_TIMESTAMP()
WHERE id = 236 AND document_id = 7 AND LOCATE(BINARY 'ärgita. Ka-s võiksim', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ema Jumala-st tul', 'ema Jumalast tul'), updated_at = UTC_TIMESTAMP()
WHERE id = 236 AND document_id = 7 AND LOCATE(BINARY 'ema Jumala-st tul', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ema jumala st tul', 'ema jumalast tul'), updated_at = UTC_TIMESTAMP()
WHERE id = 236 AND document_id = 7 AND LOCATE(BINARY 'ema jumala st tul', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'use kas või pii', 'use kasvõi pii'), updated_at = UTC_TIMESTAMP()
WHERE id = 236 AND document_id = 7 AND LOCATE(BINARY 'use kas või pii', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'märgita ka s võiksim', 'märgita kas võiksim'), updated_at = UTC_TIMESTAMP()
WHERE id = 236 AND document_id = 7 AND LOCATE(BINARY 'märgita ka s võiksim', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ele kir ja tei', 'ele kirja tei'), updated_at = UTC_TIMESTAMP()
WHERE id = 236 AND document_id = 7 AND LOCATE(BINARY 'ele kir ja tei', BINARY search_text) > 0;

-- 1971/24 VÕIT USU KAUDU
UPDATE chapters SET body = REPLACE(body, 'kui jutlusta- ja raä', 'kui jutlustaja raä'), updated_at = UTC_TIMESTAMP()
WHERE id = 237 AND document_id = 7 AND LOCATE(BINARY 'kui jutlusta- ja raä', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ma:püüan riik:ri', 'ma:püüan raäkima:raäkis riik:ri'), updated_at = UTC_TIMESTAMP()
WHERE id = 237 AND document_id = 7 AND LOCATE(BINARY 'ma:püüan riik:ri', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'jutlustama:jutlusta ', ''), updated_at = UTC_TIMESTAMP()
WHERE id = 237 AND document_id = 7 AND LOCATE(BINARY 'jutlustama:jutlusta ', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'kui jutlusta ja raä', 'kui jutlustaja raä'), updated_at = UTC_TIMESTAMP()
WHERE id = 237 AND document_id = 7 AND LOCATE(BINARY 'kui jutlusta ja raä', BINARY search_text) > 0;

-- 1971/25 AMETI ÜLEANDMISEL
UPDATE chapters SET body = REPLACE(body, ' on 30- st saa', ' on 30-st saa'), updated_at = UTC_TIMESTAMP()
WHERE id = 238 AND document_id = 7 AND LOCATE(BINARY ' on 30- st saa', BINARY body) > 0;

-- 1971/26 ELU VASTUTUSTUNDEGA
UPDATE chapters SET body = REPLACE(body, 'vas Pa-uluse mur', 'vas Pauluse mur'), updated_at = UTC_TIMESTAMP()
WHERE id = 239 AND document_id = 7 AND LOCATE(BINARY 'vas Pa-uluse mur', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'vas pa uluse mur', 'vas pauluse mur'), updated_at = UTC_TIMESTAMP()
WHERE id = 239 AND document_id = 7 AND LOCATE(BINARY 'vas pa uluse mur', BINARY search_text) > 0;

-- 1971/28 TALL KESET AUJÄRGE
UPDATE chapters SET body = REPLACE(body, 'aga va- ja ase', 'aga vaja ase'), updated_at = UTC_TIMESTAMP()
WHERE id = 241 AND document_id = 7 AND LOCATE(BINARY 'aga va- ja ase', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'sed jätava-d Jum', 'sed jätavad Jum'), updated_at = UTC_TIMESTAMP()
WHERE id = 241 AND document_id = 7 AND LOCATE(BINARY 'sed jätava-d Jum', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ega külvava-d, lõ', 'ega külvavad, lõ'), updated_at = UTC_TIMESTAMP()
WHERE id = 241 AND document_id = 7 AND LOCATE(BINARY 'ega külvava-d, lõ', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ik:kõigi lahtiru', 'ik:kõigi külvama:külvavad lahtiru'), updated_at = UTC_TIMESTAMP()
WHERE id = 241 AND document_id = 7 AND LOCATE(BINARY 'ik:kõigi lahtiru', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'järgult jääma:jä', 'järgult jätma:jätavad jääma:jä'), updated_at = UTC_TIMESTAMP()
WHERE id = 241 AND document_id = 7 AND LOCATE(BINARY 'järgult jääma:jä', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ega külvava d lõi', 'ega külvavad lõi'), updated_at = UTC_TIMESTAMP()
WHERE id = 241 AND document_id = 7 AND LOCATE(BINARY 'ega külvava d lõi', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'sed jätava d jum', 'sed jätavad jum'), updated_at = UTC_TIMESTAMP()
WHERE id = 241 AND document_id = 7 AND LOCATE(BINARY 'sed jätava d jum', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' on aga va ja asetada', ' on aga vaja asetada'), updated_at = UTC_TIMESTAMP()
WHERE id = 241 AND document_id = 7 AND LOCATE(BINARY ' on aga va ja asetada', BINARY search_text) > 0;

-- 1971/29 JEESUS JA HEAD INIMESED
UPDATE chapters SET body = REPLACE(body, ' on va- ja tee', ' on vaja tee'), updated_at = UTC_TIMESTAMP()
WHERE id = 242 AND document_id = 7 AND LOCATE(BINARY ' on va- ja tee', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'emat on va ja teenida', 'emat on vaja teenida'), updated_at = UTC_TIMESTAMP()
WHERE id = 242 AND document_id = 7 AND LOCATE(BINARY 'emat on va ja teenida', BINARY search_text) > 0;

-- 1972/1 "VEEL TÄIUSLIKUMAKS!"
UPDATE chapters SET body = REPLACE(body, 'annan edasi pühakirja sõnaga', 'annan edasi Pühakirja sõnaga'), updated_at = UTC_TIMESTAMP()
WHERE id = 245 AND document_id = 8 AND LOCATE(BINARY 'annan edasi pühakirja sõnaga', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'eil va- ja lai', 'eil vaja lai'), updated_at = UTC_TIMESTAMP()
WHERE id = 245 AND document_id = 8 AND LOCATE(BINARY 'eil va- ja lai', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'änu Jumala-le<spa', 'änu Jumalale<spa'), updated_at = UTC_TIMESTAMP()
WHERE id = 245 AND document_id = 8 AND LOCATE(BINARY 'änu Jumala-le<spa', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'on meil va ja laienda', 'on meil vaja laienda'), updated_at = UTC_TIMESTAMP()
WHERE id = 245 AND document_id = 8 AND LOCATE(BINARY 'on meil va ja laienda', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'änu jumala le et ', 'änu jumalale et '), updated_at = UTC_TIMESTAMP()
WHERE id = 245 AND document_id = 8 AND LOCATE(BINARY 'änu jumala le et ', BINARY search_text) > 0;

-- 1972/2 TEE UUELE ELULE
UPDATE chapters SET body = REPLACE(body, CHAR(13 USING utf8mb4), '')
WHERE id = 246 AND document_id = 8 AND LOCATE(CHAR(13 USING utf8mb4), body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ad. Ka-dunud poj', 'ad. Kadunud poj'), updated_at = UTC_TIMESTAMP()
WHERE id = 246 AND document_id = 8 AND LOCATE(BINARY 'ad. Ka-dunud poj', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'iti Jumala-t lau', 'iti Jumalat lau'), updated_at = UTC_TIMESTAMP()
WHERE id = 246 AND document_id = 8 AND LOCATE(BINARY 'iti Jumala-t lau', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, CONCAT('ar-</p>', CHAR(10 USING utf8mb4), '<p>EEKBL OLEVISTE KOGUDUS RAAMATUKOGU. NR. ..................</p>', CHAR(10 USING utf8mb4), '<p><span class="page-mark" title="Lehekülg 17">17</span> vama neist'), 'arvama <span class="page-mark" title="Lehekülg 17">17</span> neist'), updated_at = UTC_TIMESTAMP()
WHERE id = 246 AND document_id = 8 AND LOCATE(BINARY CONCAT('ar-</p>', CHAR(10 USING utf8mb4), '<p>EEKBL OLEVISTE KOGUDUS RAAMATUKOGU. NR. ..................</p>', CHAR(10 USING utf8mb4), '<p><span class="page-mark" title="Lehekülg 17">17</span> vama neist'), BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'dad dunuma:dunud eksi', 'dad eksi'), updated_at = UTC_TIMESTAMP()
WHERE id = 246 AND document_id = 8 AND LOCATE(BINARY 'dad dunuma:dunud eksi', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'iti jumala t lau', 'iti jumalat lau'), updated_at = UTC_TIMESTAMP()
WHERE id = 246 AND document_id = 8 AND LOCATE(BINARY 'iti jumala t lau', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'jad ka dunud poj', 'jad kadunud poj'), updated_at = UTC_TIMESTAMP()
WHERE id = 246 AND document_id = 8 AND LOCATE(BINARY 'jad ka dunud poj', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ar eekbl oleviste kogudus raamatukogu nr vama', 'arvama'), updated_at = UTC_TIMESTAMP()
WHERE id = 246 AND document_id = 8 AND LOCATE(BINARY 'ar eekbl oleviste kogudus raamatukogu nr vama', BINARY search_text) > 0;

-- 1972/3 TÕELINE USKLIKKUS
UPDATE chapters SET body = REPLACE(body, 'patuste päästjast', 'patuste Päästjast'), updated_at = UTC_TIMESTAMP()
WHERE id = 247 AND document_id = 8 AND LOCATE(BINARY 'patuste päästjast', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ude nimekir- ja vee', 'ude nimekirja vee'), updated_at = UTC_TIMESTAMP()
WHERE id = 247 AND document_id = 8 AND LOCATE(BINARY 'ude nimekir- ja vee', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'suguste nimetama', 'suguste nimekiri:nimekirja nimetama'), updated_at = UTC_TIMESTAMP()
WHERE id = 247 AND document_id = 8 AND LOCATE(BINARY 'suguste nimetama', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ude nimekir ja vee', 'ude nimekirja vee'), updated_at = UTC_TIMESTAMP()
WHERE id = 247 AND document_id = 8 AND LOCATE(BINARY 'ude nimekir ja vee', BINARY search_text) > 0;

-- 1972/5 MIKS LÖÖDI JEESUS RISTI (2)?
UPDATE chapters SET body = REPLACE(body, 'Kristuse oma päästjaks', 'Kristuse oma Päästjaks'), updated_at = UTC_TIMESTAMP()
WHERE id = 249 AND document_id = 8 AND LOCATE(BINARY 'Kristuse oma päästjaks', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'tia kir- ja 3.p', 'tia kirja 3.p'), updated_at = UTC_TIMESTAMP()
WHERE id = 249 AND document_id = 8 AND LOCATE(BINARY 'tia kir- ja 3.p', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'tia kir ja 3 p', 'tia kirja 3 p'), updated_at = UTC_TIMESTAMP()
WHERE id = 249 AND document_id = 8 AND LOCATE(BINARY 'tia kir ja 3 p', BINARY search_text) > 0;

-- 1972/7 LISAGE OMA USULE...
UPDATE chapters SET body = REPLACE(body, 'ist vil-ja.</p', 'ist vilja.</p'), updated_at = UTC_TIMESTAMP()
WHERE id = 251 AND document_id = 8 AND LOCATE(BINARY 'ist vil-ja.</p', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ale tunnista-da Kri', 'ale tunnistada Kri'), updated_at = UTC_TIMESTAMP()
WHERE id = 251 AND document_id = 8 AND LOCATE(BINARY 'ale tunnista-da Kri', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, ' Ta aseta-s mär', ' Ta asetas mär'), updated_at = UTC_TIMESTAMP()
WHERE id = 251 AND document_id = 8 AND LOCATE(BINARY ' Ta aseta-s mär', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ses tunnistama:tunnista täh', 'ses tunnistama:tunnistada täh'), updated_at = UTC_TIMESTAMP()
WHERE id = 251 AND document_id = 8 AND LOCATE(BINARY 'ses tunnistama:tunnista täh', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'asetama:aseta:asetada:asetas', 'asetama:asetada:asetas'), updated_at = UTC_TIMESTAMP()
WHERE id = 251 AND document_id = 8 AND LOCATE(BINARY 'asetama:aseta:asetada:asetas', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' ta aseta s mär', ' ta asetas mär'), updated_at = UTC_TIMESTAMP()
WHERE id = 251 AND document_id = 8 AND LOCATE(BINARY ' ta aseta s mär', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ale tunnista da kri', 'ale tunnistada kri'), updated_at = UTC_TIMESTAMP()
WHERE id = 251 AND document_id = 8 AND LOCATE(BINARY 'ale tunnista da kri', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ist vil ja kas', 'ist vilja kas'), updated_at = UTC_TIMESTAMP()
WHERE id = 251 AND document_id = 8 AND LOCATE(BINARY 'ist vil ja kas', BINARY search_text) > 0;

-- 1972/8 KAKS VÕIMALUST
UPDATE chapters SET body = REPLACE(body, CHAR(13 USING utf8mb4), '')
WHERE id = 252 AND document_id = 8 AND LOCATE(CHAR(13 USING utf8mb4), body) > 0;
UPDATE chapters SET body = REPLACE(body, ' ja Maar- ja lah', ' ja Maarja lah'), updated_at = UTC_TIMESTAMP()
WHERE id = 252 AND document_id = 8 AND LOCATE(BINARY ' ja Maar- ja lah', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, ' on va- ja and', ' on vaja and'), updated_at = UTC_TIMESTAMP()
WHERE id = 252 AND document_id = 8 AND LOCATE(BINARY ' on va- ja and', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, CONCAT('valitsek-<span class="page-mark" title="Lehekülg 76">76</span> - 78 <span class="unsure" title="Ebakindel sõna">[?]</span> -</p>', CHAR(10 USING utf8mb4), '<p>Kaks võimalust</p>', CHAR(10 USING utf8mb4), '<p>sid tema'), 'valitseksid <span class="page-mark" title="Lehekülg 76">76</span> tema'), updated_at = UTC_TIMESTAMP()
WHERE id = 252 AND document_id = 8 AND LOCATE(BINARY CONCAT('valitsek-<span class="page-mark" title="Lehekülg 76">76</span> - 78 <span class="unsure" title="Ebakindel sõna">[?]</span> -</p>', CHAR(10 USING utf8mb4), '<p>Kaks võimalust</p>', CHAR(10 USING utf8mb4), '<p>sid tema'), BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'meil on va ja anda tõ', 'meil on vaja anda tõ'), updated_at = UTC_TIMESTAMP()
WHERE id = 252 AND document_id = 8 AND LOCATE(BINARY 'meil on va ja anda tõ', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' ja maar ja lah', ' ja maarja lah'), updated_at = UTC_TIMESTAMP()
WHERE id = 252 AND document_id = 8 AND LOCATE(BINARY ' ja maar ja lah', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ida valitsema:valitseb:valitseda:valitseks var', 'ida valitsema:valitseb:valitseda:valitseks:valitseksid var'), updated_at = UTC_TIMESTAMP()
WHERE id = 252 AND document_id = 8 AND LOCATE(BINARY 'ida valitsema:valitseb:valitseda:valitseks var', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'valitsek 78 kaks võimalust sid', 'valitseksid'), updated_at = UTC_TIMESTAMP()
WHERE id = 252 AND document_id = 8 AND LOCATE(BINARY 'valitsek 78 kaks võimalust sid', BINARY search_text) > 0;

-- 1972/10 PUHTAD SÕNA PÄRAST
UPDATE chapters SET body = REPLACE(body, 'neid pühakirja kohti', 'neid Pühakirja kohti'), updated_at = UTC_TIMESTAMP()
WHERE id = 254 AND document_id = 8 AND LOCATE(BINARY 'neid pühakirja kohti', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'eda ka-sutama.Üht', 'eda kasutama.Üht'), updated_at = UTC_TIMESTAMP()
WHERE id = 254 AND document_id = 8 AND LOCATE(BINARY 'eda ka-sutama.Üht', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'eda ka sutama üht', 'eda kasutama üht'), updated_at = UTC_TIMESTAMP()
WHERE id = 254 AND document_id = 8 AND LOCATE(BINARY 'eda ka sutama üht', BINARY search_text) > 0;

-- 1972/11 "NEMAD ON TEMA VÕITNUD"
UPDATE chapters SET body = REPLACE(body, ' julged.Ara-d aga ei ', ' julged.Arad aga ei '), updated_at = UTC_TIMESTAMP()
WHERE id = 255 AND document_id = 8 AND LOCATE(BINARY ' julged.Ara-d aga ei ', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'tli arg:ara arm', 'tli arg:arad arm'), updated_at = UTC_TIMESTAMP()
WHERE id = 255 AND document_id = 8 AND LOCATE(BINARY 'tli arg:ara arm', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' julged ara d aga ei ', ' julged arad aga ei '), updated_at = UTC_TIMESTAMP()
WHERE id = 255 AND document_id = 8 AND LOCATE(BINARY ' julged ara d aga ei ', BINARY search_text) > 0;

-- 1972/12 JEESUSE SUHTUMINE KODUSSE
UPDATE chapters SET body = REPLACE(body, 'ust väl- ja ait', 'ust välja ait'), updated_at = UTC_TIMESTAMP()
WHERE id = 256 AND document_id = 8 AND LOCATE(BINARY 'ust väl- ja ait', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ust väl ja ait', 'ust välja ait'), updated_at = UTC_TIMESTAMP()
WHERE id = 256 AND document_id = 8 AND LOCATE(BINARY 'ust väl ja ait', BINARY search_text) > 0;

-- 1972/13 KANNA VILJA KANNATLIKKUSES!
UPDATE chapters SET body = REPLACE(body, 'mis vil- ja ei ', 'mis vilja ei '), updated_at = UTC_TIMESTAMP()
WHERE id = 257 AND document_id = 8 AND LOCATE(BINARY 'mis vil- ja ei ', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'imu vil- ja. Se', 'imu vilja. Se'), updated_at = UTC_TIMESTAMP()
WHERE id = 257 AND document_id = 8 AND LOCATE(BINARY 'imu vil- ja. Se', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'imu vil ja sed', 'imu vilja sed'), updated_at = UTC_TIMESTAMP()
WHERE id = 257 AND document_id = 8 AND LOCATE(BINARY 'imu vil ja sed', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'mis vil ja ei ', 'mis vilja ei '), updated_at = UTC_TIMESTAMP()
WHERE id = 257 AND document_id = 8 AND LOCATE(BINARY 'mis vil ja ei ', BINARY search_text) > 0;

-- 1972/15 KAS ON INIMESE ELUS JUMALA JUHTIMINE?
UPDATE chapters SET body = REPLACE(body, ' on va- ja <em', ' on vaja <em'), updated_at = UTC_TIMESTAMP()
WHERE id = 259 AND document_id = 8 AND LOCATE(BINARY ' on va- ja <em', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'leks on va ja lõpetad', 'leks on vaja lõpetad'), updated_at = UTC_TIMESTAMP()
WHERE id = 259 AND document_id = 8 AND LOCATE(BINARY 'leks on va ja lõpetad', BINARY search_text) > 0;

-- 1972/16 KUIDAS JUHIB MEID JUMAL?
UPDATE chapters SET body = REPLACE(body, 'juhib meid pühakirja kaudu', 'juhib meid Pühakirja kaudu'), updated_at = UTC_TIMESTAMP()
WHERE id = 260 AND document_id = 8 AND LOCATE(BINARY 'juhib meid pühakirja kaudu', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'Juba pühakirja tekkimisest', 'Juba Pühakirja tekkimisest'), updated_at = UTC_TIMESTAMP()
WHERE id = 260 AND document_id = 8 AND LOCATE(BINARY 'Juba pühakirja tekkimisest', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'on siis pühakiri', 'on siis Pühakiri'), updated_at = UTC_TIMESTAMP()
WHERE id = 260 AND document_id = 8 AND LOCATE(BINARY 'on siis pühakiri', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'pühakirja. Sellepärast', 'Pühakirja. Sellepärast'), updated_at = UTC_TIMESTAMP()
WHERE id = 260 AND document_id = 8 AND LOCATE(BINARY 'pühakirja. Sellepärast', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ei mõista pühakirja', 'ei mõista Pühakirja'), updated_at = UTC_TIMESTAMP()
WHERE id = 260 AND document_id = 8 AND LOCATE(BINARY 'ei mõista pühakirja', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'otsi-</em> <em>ja', 'otsija'), updated_at = UTC_TIMESTAMP()
WHERE id = 260 AND document_id = 8 AND LOCATE(BINARY 'otsi-</em> <em>ja', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, ' ja kuuleva-d Püh', ' ja kuulevad Püh'), updated_at = UTC_TIMESTAMP()
WHERE id = 260 AND document_id = 8 AND LOCATE(BINARY ' ja kuuleva-d Püh', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, ' et jala-d kan', ' et jalad kan'), updated_at = UTC_TIMESTAMP()
WHERE id = 260 AND document_id = 8 AND LOCATE(BINARY ' et jala-d kan', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'em> moodustava-d ka ', 'em> moodustavad ka '), updated_at = UTC_TIMESTAMP()
WHERE id = 260 AND document_id = 8 AND LOCATE(BINARY 'em> moodustava-d ka ', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'momendil muistne', 'momendil moodustama:moodustavad muistne'), updated_at = UTC_TIMESTAMP()
WHERE id = 260 AND document_id = 8 AND LOCATE(BINARY 'momendil muistne', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'kuulma:kuuldes:kuuleb:kuulgu:kuulis:kuulsid', 'kuulma:kuuldes:kuuleb:kuulevad:kuulgu:kuulis:kuulsid'), updated_at = UTC_TIMESTAMP()
WHERE id = 260 AND document_id = 8 AND LOCATE(BINARY 'kuulma:kuuldes:kuuleb:kuulgu:kuulis:kuulsid', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'did jalg:jala joo', 'did jalg:jalad joo'), updated_at = UTC_TIMESTAMP()
WHERE id = 260 AND document_id = 8 AND LOCATE(BINARY 'did jalg:jala joo', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'hte otsi ja läh', 'hte otsija läh'), updated_at = UTC_TIMESTAMP()
WHERE id = 260 AND document_id = 8 AND LOCATE(BINARY 'hte otsi ja läh', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'sed moodustava d ka ', 'sed moodustavad ka '), updated_at = UTC_TIMESTAMP()
WHERE id = 260 AND document_id = 8 AND LOCATE(BINARY 'sed moodustava d ka ', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' et jala d kan', ' et jalad kan'), updated_at = UTC_TIMESTAMP()
WHERE id = 260 AND document_id = 8 AND LOCATE(BINARY ' et jala d kan', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' ja kuuleva d püh', ' ja kuulevad püh'), updated_at = UTC_TIMESTAMP()
WHERE id = 260 AND document_id = 8 AND LOCATE(BINARY ' ja kuuleva d püh', BINARY search_text) > 0;

-- 1972/17 MIKS ON JUMALA JUHTIMIST RASKE LEIDA?
UPDATE chapters SET body = REPLACE(body, 'inimese looja,', 'inimese Looja,'), updated_at = UTC_TIMESTAMP()
WHERE id = 261 AND document_id = 8 AND LOCATE(BINARY 'inimese looja,', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, ' ja Õnnistegi- ja Jee', ' ja Õnnistegija Jee'), updated_at = UTC_TIMESTAMP()
WHERE id = 261 AND document_id = 8 AND LOCATE(BINARY ' ja Õnnistegi- ja Jee', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, ' on va-</em> <em>ja vee', ' on vaja vee'), updated_at = UTC_TIMESTAMP()
WHERE id = 261 AND document_id = 8 AND LOCATE(BINARY ' on va-</em> <em>ja vee', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'va-</em> <em>ja', 'vaja'), updated_at = UTC_TIMESTAMP()
WHERE id = 261 AND document_id = 8 AND LOCATE(BINARY 'va-</em> <em>ja', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ist lõpeva-d tän', 'ist lõpevad tän'), updated_at = UTC_TIMESTAMP()
WHERE id = 261 AND document_id = 8 AND LOCATE(BINARY 'ist lõpeva-d tän', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'jal kasvata-da mei', 'jal kasvatada mei'), updated_at = UTC_TIMESTAMP()
WHERE id = 261 AND document_id = 8 AND LOCATE(BINARY 'jal kasvata-da mei', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ida korra-ga. Ol', 'ida korraga. Ol'), updated_at = UTC_TIMESTAMP()
WHERE id = 261 AND document_id = 8 AND LOCATE(BINARY 'ida korra-ga. Ol', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'lõppema:lõppenud', 'lõpma:lõpevad lõppema:lõpevad:lõppenud'), updated_at = UTC_TIMESTAMP()
WHERE id = 261 AND document_id = 8 AND LOCATE(BINARY 'lõppema:lõppenud', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'kord:korra:korral', 'kord:korral'), updated_at = UTC_TIMESTAMP()
WHERE id = 261 AND document_id = 8 AND LOCATE(BINARY 'kord:korra:korral', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ise kasvatama:kasvata kav', 'ise kasvatama:kasvatada kav'), updated_at = UTC_TIMESTAMP()
WHERE id = 261 AND document_id = 8 AND LOCATE(BINARY 'ise kasvatama:kasvata kav', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ida korra ga ole', 'ida korraga ole'), updated_at = UTC_TIMESTAMP()
WHERE id = 261 AND document_id = 8 AND LOCATE(BINARY 'ida korra ga ole', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'sele on va ja ka veel', 'sele on vaja ka veel'), updated_at = UTC_TIMESTAMP()
WHERE id = 261 AND document_id = 8 AND LOCATE(BINARY 'sele on va ja ka veel', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'alve on va ja veel ot', 'alve on vaja veel ot'), updated_at = UTC_TIMESTAMP()
WHERE id = 261 AND document_id = 8 AND LOCATE(BINARY 'alve on va ja veel ot', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' ja õnnistegi ja jee', ' ja õnnistegija jee'), updated_at = UTC_TIMESTAMP()
WHERE id = 261 AND document_id = 8 AND LOCATE(BINARY ' ja õnnistegi ja jee', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'jal kasvata da mei', 'jal kasvatada mei'), updated_at = UTC_TIMESTAMP()
WHERE id = 261 AND document_id = 8 AND LOCATE(BINARY 'jal kasvata da mei', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ist lõpeva d tän', 'ist lõpevad tän'), updated_at = UTC_TIMESTAMP()
WHERE id = 261 AND document_id = 8 AND LOCATE(BINARY 'ist lõpeva d tän', BINARY search_text) > 0;

-- 1972/18 HEROODESE USUELU
UPDATE chapters SET body = REPLACE(body, 'ele kur- ja teh', 'ele kurja teh'), updated_at = UTC_TIMESTAMP()
WHERE id = 262 AND document_id = 8 AND LOCATE(BINARY 'ele kur- ja teh', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ale kuri:kurjaks kut', 'ale kuri:kurja:kurjaks kut'), updated_at = UTC_TIMESTAMP()
WHERE id = 262 AND document_id = 8 AND LOCATE(BINARY 'ale kuri:kurjaks kut', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ele kur ja teh', 'ele kurja teh'), updated_at = UTC_TIMESTAMP()
WHERE id = 262 AND document_id = 8 AND LOCATE(BINARY 'ele kur ja teh', BINARY search_text) > 0;

-- 1972/19 KUIDAS VÕIB PATUNE PÄÄSEDA?
UPDATE chapters SET body = REPLACE(body, ' on Jumala-l vee', ' on Jumalal vee'), updated_at = UTC_TIMESTAMP()
WHERE id = 263 AND document_id = 8 AND LOCATE(BINARY ' on Jumala-l vee', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' on jumala l vee', ' on jumalal vee'), updated_at = UTC_TIMESTAMP()
WHERE id = 263 AND document_id = 8 AND LOCATE(BINARY ' on jumala l vee', BINARY search_text) > 0;

-- 1972/20 JUMALAST JUHITUD
UPDATE chapters SET body = REPLACE(body, CHAR(13 USING utf8mb4), '')
WHERE id = 264 AND document_id = 8 AND LOCATE(CHAR(13 USING utf8mb4), body) > 0;
UPDATE chapters SET body = REPLACE(body, ' ja Maar- ja läh', ' ja Maarja läh'), updated_at = UTC_TIMESTAMP()
WHERE id = 264 AND document_id = 8 AND LOCATE(BINARY ' ja Maar- ja läh', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'mis lubava-d ini', 'mis lubavad ini'), updated_at = UTC_TIMESTAMP()
WHERE id = 264 AND document_id = 8 AND LOCATE(BINARY 'mis lubava-d ini', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'nud ülitarga-sti, as', 'nud ülitargasti, as'), updated_at = UTC_TIMESTAMP()
WHERE id = 264 AND document_id = 8 AND LOCATE(BINARY 'nud ülitarga-sti, as', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, CONCAT('osa-<span class="page-mark" title="Lehekülg 200">200</span> - 2 00 -</p>', CHAR(10 USING utf8mb4), '<p><em>Jumalast juhitud</em></p>', CHAR(10 USING utf8mb4), '<p>duses sellega'), 'osaduses <span class="page-mark" title="Lehekülg 200">200</span> sellega'), updated_at = UTC_TIMESTAMP()
WHERE id = 264 AND document_id = 8 AND LOCATE(BINARY CONCAT('osa-<span class="page-mark" title="Lehekülg 200">200</span> - 2 00 -</p>', CHAR(10 USING utf8mb4), '<p><em>Jumalast juhitud</em></p>', CHAR(10 USING utf8mb4), '<p>duses sellega'), BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ülitark:ülitarga ', ''), updated_at = UTC_TIMESTAMP()
WHERE id = 264 AND document_id = 8 AND LOCATE(BINARY 'ülitark:ülitarga ', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'vad lubama:luba:lubanud:lubatakse läh', 'vad lubama:luba:lubanud:lubatakse:lubavad läh'), updated_at = UTC_TIMESTAMP()
WHERE id = 264 AND document_id = 8 AND LOCATE(BINARY 'vad lubama:luba:lubanud:lubatakse läh', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' ja maar ja läh', ' ja maarja läh'), updated_at = UTC_TIMESTAMP()
WHERE id = 264 AND document_id = 8 AND LOCATE(BINARY ' ja maar ja läh', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'nud ülitarga sti ase', 'nud ülitargasti ase'), updated_at = UTC_TIMESTAMP()
WHERE id = 264 AND document_id = 8 AND LOCATE(BINARY 'nud ülitarga sti ase', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'mis lubava d ini', 'mis lubavad ini'), updated_at = UTC_TIMESTAMP()
WHERE id = 264 AND document_id = 8 AND LOCATE(BINARY 'mis lubava d ini', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'osa 2 00 jumalast juhitud duses', 'osaduses'), updated_at = UTC_TIMESTAMP()
WHERE id = 264 AND document_id = 8 AND LOCATE(BINARY 'osa 2 00 jumalast juhitud duses', BINARY search_text) > 0;

-- 1972/21 EKSIMINE TÜHJUSES
UPDATE chapters SET body = REPLACE(body, 'nde aha-stusest nin', 'nde ahastusest nin'), updated_at = UTC_TIMESTAMP()
WHERE id = 265 AND document_id = 8 AND LOCATE(BINARY 'nde aha-stusest nin', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'lm. Maailma-s on ', 'lm. Maailmas on '), updated_at = UTC_TIMESTAMP()
WHERE id = 265 AND document_id = 8 AND LOCATE(BINARY 'lm. Maailma-s on ', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'alm maailma s on ', 'alm maailmas on '), updated_at = UTC_TIMESTAMP()
WHERE id = 265 AND document_id = 8 AND LOCATE(BINARY 'alm maailma s on ', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'nde aha stusest nin', 'nde ahastusest nin'), updated_at = UTC_TIMESTAMP()
WHERE id = 265 AND document_id = 8 AND LOCATE(BINARY 'nde aha stusest nin', BINARY search_text) > 0;

-- 1972/22 LEIB ÕPETAB
UPDATE chapters SET body = REPLACE(body, 'nud pika-d päe', 'nud pikad päe'), updated_at = UTC_TIMESTAMP()
WHERE id = 266 AND document_id = 8 AND LOCATE(BINARY 'nud pika-d päe', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'lis pikk:pika poe', 'lis pikk:pikad poe'), updated_at = UTC_TIMESTAMP()
WHERE id = 266 AND document_id = 8 AND LOCATE(BINARY 'lis pikk:pika poe', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'nud pika d päe', 'nud pikad päe'), updated_at = UTC_TIMESTAMP()
WHERE id = 266 AND document_id = 8 AND LOCATE(BINARY 'nud pika d päe', BINARY search_text) > 0;

-- 1972/23 AGAR RAHVAS
UPDATE chapters SET body = REPLACE(body, 'rea kir- ja sõn', 'rea kirja sõn'), updated_at = UTC_TIMESTAMP()
WHERE id = 267 AND document_id = 8 AND LOCATE(BINARY 'rea kir- ja sõn', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'nud kiri:kirjas kod', 'nud kiri:kirja:kirjas kod'), updated_at = UTC_TIMESTAMP()
WHERE id = 267 AND document_id = 8 AND LOCATE(BINARY 'nud kiri:kirjas kod', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'rea kir ja sõn', 'rea kirja sõn'), updated_at = UTC_TIMESTAMP()
WHERE id = 267 AND document_id = 8 AND LOCATE(BINARY 'rea kir ja sõn', BINARY search_text) > 0;

-- 1972/24 MOOSESE VALIK
UPDATE chapters SET body = REPLACE(body, 'oos ka-svanud, lõ', 'oos kasvanud, lõ'), updated_at = UTC_TIMESTAMP()
WHERE id = 268 AND document_id = 8 AND LOCATE(BINARY 'oos ka-svanud, lõ', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'sutanud keegi:ke', 'sutanud kasvama:kasvanud keegi:ke'), updated_at = UTC_TIMESTAMP()
WHERE id = 268 AND document_id = 8 AND LOCATE(BINARY 'sutanud keegi:ke', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'oos ka svanud lõb', 'oos kasvanud lõb'), updated_at = UTC_TIMESTAMP()
WHERE id = 268 AND document_id = 8 AND LOCATE(BINARY 'oos ka svanud lõb', BINARY search_text) > 0;

-- 1972/25 LANGEVAD TÄHED
UPDATE chapters SET body = REPLACE(body, 'ese Po- ja kau', 'ese Poja kau'), updated_at = UTC_TIMESTAMP()
WHERE id = 269 AND document_id = 8 AND LOCATE(BINARY 'ese Po- ja kau', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'inimese po ja kaudu s', 'inimese poja kaudu s'), updated_at = UTC_TIMESTAMP()
WHERE id = 269 AND document_id = 8 AND LOCATE(BINARY 'inimese po ja kaudu s', BINARY search_text) > 0;

-- 1972/26 "JUMALA RIIK ON LÄHEDAL"
UPDATE chapters SET body = REPLACE(body, 'süü lepita- ja on ', 'süü lepitaja on '), updated_at = UTC_TIMESTAMP()
WHERE id = 270 AND document_id = 8 AND LOCATE(BINARY 'süü lepita- ja on ', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'elt enna-st tae', 'elt ennast tae'), updated_at = UTC_TIMESTAMP()
WHERE id = 270 AND document_id = 8 AND LOCATE(BINARY 'elt enna-st tae', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'lepitama:lepita ', ''), updated_at = UTC_TIMESTAMP()
WHERE id = 270 AND document_id = 8 AND LOCATE(BINARY 'lepitama:lepita ', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'süü lepita ja on ', 'süü lepitaja on '), updated_at = UTC_TIMESTAMP()
WHERE id = 270 AND document_id = 8 AND LOCATE(BINARY 'süü lepita ja on ', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'elt enna st tae', 'elt ennast tae'), updated_at = UTC_TIMESTAMP()
WHERE id = 270 AND document_id = 8 AND LOCATE(BINARY 'elt enna st tae', BINARY search_text) > 0;

-- 1972/28 PÄÄSTMISE KUTSE
UPDATE chapters SET body = REPLACE(body, 'ab "Pääst- ja".) ', 'ab "Päästja".) '), updated_at = UTC_TIMESTAMP()
WHERE id = 272 AND document_id = 8 AND LOCATE(BINARY 'ab "Pääst- ja".) ', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'dab pääst ja ja ', 'dab päästja ja '), updated_at = UTC_TIMESTAMP()
WHERE id = 272 AND document_id = 8 AND LOCATE(BINARY 'dab pääst ja ja ', BINARY search_text) > 0;

-- 1973/1 KOLM SOOVI UUEKS AASTAKS
UPDATE chapters SET body = REPLACE(body, 'jõgede loojat', 'jõgede Loojat'), updated_at = UTC_TIMESTAMP()
WHERE id = 273 AND document_id = 9 AND LOCATE(BINARY 'jõgede loojat', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ast väl- ja jät', 'ast välja jät'), updated_at = UTC_TIMESTAMP()
WHERE id = 273 AND document_id = 9 AND LOCATE(BINARY 'ast väl- ja jät', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ast väl ja jät', 'ast välja jät'), updated_at = UTC_TIMESTAMP()
WHERE id = 273 AND document_id = 9 AND LOCATE(BINARY 'ast väl ja jät', BINARY search_text) > 0;

-- 1973/3 VANEM POEG
UPDATE chapters SET body = REPLACE(body, 'öelda pühakirja sõnade', 'öelda Pühakirja sõnade'), updated_at = UTC_TIMESTAMP()
WHERE id = 275 AND document_id = 9 AND LOCATE(BINARY 'öelda pühakirja sõnade', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'isa väl- ja ja ', 'isa välja ja '), updated_at = UTC_TIMESTAMP()
WHERE id = 275 AND document_id = 9 AND LOCATE(BINARY 'isa väl- ja ja ', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'isa väl ja ja ', 'isa välja ja '), updated_at = UTC_TIMESTAMP()
WHERE id = 275 AND document_id = 9 AND LOCATE(BINARY 'isa väl ja ja ', BINARY search_text) > 0;

-- 1973/8 "SEE ON LÕPETATUD!"
UPDATE chapters SET body = REPLACE(body, 'oma Po- ja ja ', 'oma Poja ja '), updated_at = UTC_TIMESTAMP()
WHERE id = 280 AND document_id = 9 AND LOCATE(BINARY 'oma Po- ja ja ', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'oma po- ja pää', 'oma poja pää'), updated_at = UTC_TIMESTAMP()
WHERE id = 280 AND document_id = 9 AND LOCATE(BINARY 'oma po- ja pää', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'tte oma po ja päästmi', 'tte oma poja päästmi'), updated_at = UTC_TIMESTAMP()
WHERE id = 280 AND document_id = 9 AND LOCATE(BINARY 'tte oma po ja päästmi', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'mal oma po ja ja nüüd', 'mal oma poja ja nüüd'), updated_at = UTC_TIMESTAMP()
WHERE id = 280 AND document_id = 9 AND LOCATE(BINARY 'mal oma po ja ja nüüd', BINARY search_text) > 0;

-- 1973/9 ÜLESTÕUSMISE HIRM JA RÕÕM
UPDATE chapters SET body = REPLACE(body, 'oli otse- kui väl', 'oli otsekui väl'), updated_at = UTC_TIMESTAMP()
WHERE id = 281 AND document_id = 9 AND LOCATE(BINARY 'oli otse- kui väl', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'kõrvalekaldu- ja', 'kõrvalekalduja'), updated_at = UTC_TIMESTAMP()
WHERE id = 281 AND document_id = 9 AND LOCATE(BINARY 'kõrvalekaldu- ja', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'kõrvalekaldu ja', 'kõrvalekalduja'), updated_at = UTC_TIMESTAMP()
WHERE id = 281 AND document_id = 9 AND LOCATE(BINARY 'kõrvalekaldu ja', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'oli otse kui väl', 'oli otsekui väl'), updated_at = UTC_TIMESTAMP()
WHERE id = 281 AND document_id = 9 AND LOCATE(BINARY 'oli otse kui väl', BINARY search_text) > 0;

-- 1973/10 "LASKE ENDID PÄÄSTA!"
UPDATE chapters SET body = REPLACE(body, 'Po-</em> <em>ja', 'Poja'), updated_at = UTC_TIMESTAMP()
WHERE id = 282 AND document_id = 9 AND LOCATE(BINARY 'Po-</em> <em>ja', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ilkasid poetama:', 'ilkasid poeg:poja poetama:'), updated_at = UTC_TIMESTAMP()
WHERE id = 282 AND document_id = 9 AND LOCATE(BINARY 'ilkasid poetama:', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'aks oma po ja tema su', 'aks oma poja tema su'), updated_at = UTC_TIMESTAMP()
WHERE id = 282 AND document_id = 9 AND LOCATE(BINARY 'aks oma po ja tema su', BINARY search_text) > 0;

-- 1973/11 VARISER JA TÖLNER
UPDATE chapters SET body = REPLACE(body, ' on va- ja kin', ' on vaja kin'), updated_at = UTC_TIMESTAMP()
WHERE id = 283 AND document_id = 9 AND LOCATE(BINARY ' on va- ja kin', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ures on va ja kindlal', 'ures on vaja kindlal'), updated_at = UTC_TIMESTAMP()
WHERE id = 283 AND document_id = 9 AND LOCATE(BINARY 'ures on va ja kindlal', BINARY search_text) > 0;

-- 1973/12 HOIATUS VÕÕRA IKKE EEST
UPDATE chapters SET body = REPLACE(body, CHAR(13 USING utf8mb4), '')
WHERE id = 284 AND document_id = 9 AND LOCATE(CHAR(13 USING utf8mb4), body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ulus ei jä-ä rahule ', 'ulus ei jää rahule '), updated_at = UTC_TIMESTAMP()
WHERE id = 284 AND document_id = 9 AND LOCATE(BINARY 'ulus ei jä-ä rahule ', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, CONCAT('pühale <span class="page-mark" title="Lehekülg 108">108</span> - lo8 -</p>', CHAR(10 USING utf8mb4), '<p><em>Hoiatus võõra ikke eest</em></p>', CHAR(10 USING utf8mb4), '<p>tööle'), 'pühale <span class="page-mark" title="Lehekülg 108">108</span> tööle'), updated_at = UTC_TIMESTAMP()
WHERE id = 284 AND document_id = 9 AND LOCATE(BINARY CONCAT('pühale <span class="page-mark" title="Lehekülg 108">108</span> - lo8 -</p>', CHAR(10 USING utf8mb4), '<p><em>Hoiatus võõra ikke eest</em></p>', CHAR(10 USING utf8mb4), '<p>tööle'), BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'jääma:jääb:jääda:jääks:jäänud', 'jääma:jää:jääb:jääda:jääks:jäänud'), updated_at = UTC_TIMESTAMP()
WHERE id = 284 AND document_id = 9 AND LOCATE(BINARY 'jääma:jääb:jääda:jääks:jäänud', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ulus ei jä ä rahule ', 'ulus ei jää rahule '), updated_at = UTC_TIMESTAMP()
WHERE id = 284 AND document_id = 9 AND LOCATE(BINARY 'ulus ei jä ä rahule ', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' lo8 hoiatus võõra ikke eest', ''), updated_at = UTC_TIMESTAMP()
WHERE id = 284 AND document_id = 9 AND LOCATE(BINARY ' lo8 hoiatus võõra ikke eest', BINARY search_text) > 0;

-- 1973/13 ELAVA JUMALA TEMPEL
UPDATE chapters SET body = REPLACE(body, 'kõigeväeline Issand', 'Kõigeväeline Issand'), updated_at = UTC_TIMESTAMP()
WHERE id = 285 AND document_id = 9 AND LOCATE(BINARY 'kõigeväeline Issand', BINARY body) > 0;

-- 1973/14 "PUHASTAGEM ENDID!"
UPDATE chapters SET body = REPLACE(body, 'Nimetatud pühakirja salmidest', 'Nimetatud Pühakirja salmidest'), updated_at = UTC_TIMESTAMP()
WHERE id = 286 AND document_id = 9 AND LOCATE(BINARY 'Nimetatud pühakirja salmidest', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'oli va- ja enn', 'oli vaja enn'), updated_at = UTC_TIMESTAMP()
WHERE id = 286 AND document_id = 9 AND LOCATE(BINARY 'oli va- ja enn', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'oli va-</em> <em>ja "li', 'oli vaja "li'), updated_at = UTC_TIMESTAMP()
WHERE id = 286 AND document_id = 9 AND LOCATE(BINARY 'oli va-</em> <em>ja "li', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, ' on va- ja enn', ' on vaja enn'), updated_at = UTC_TIMESTAMP()
WHERE id = 286 AND document_id = 9 AND LOCATE(BINARY ' on va- ja enn', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'va-</em> <em>ja', 'vaja'), updated_at = UTC_TIMESTAMP()
WHERE id = 286 AND document_id = 9 AND LOCATE(BINARY 'va-</em> <em>ja', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ada oli va ja ka vaim', 'ada oli vaja ka vaim'), updated_at = UTC_TIMESTAMP()
WHERE id = 286 AND document_id = 9 AND LOCATE(BINARY 'ada oli va ja ka vaim', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'dest on va ja ennast ', 'dest on vaja ennast '), updated_at = UTC_TIMESTAMP()
WHERE id = 286 AND document_id = 9 AND LOCATE(BINARY 'dest on va ja ennast ', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ada oli va ja liha rü', 'ada oli vaja liha rü'), updated_at = UTC_TIMESTAMP()
WHERE id = 286 AND document_id = 9 AND LOCATE(BINARY 'ada oli va ja liha rü', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'kul oli va ja ennast ', 'kul oli vaja ennast '), updated_at = UTC_TIMESTAMP()
WHERE id = 286 AND document_id = 9 AND LOCATE(BINARY 'kul oli va ja ennast ', BINARY search_text) > 0;

-- 1973/15 PÄÄSTMISE RÕÕM
UPDATE chapters SET body = REPLACE(body, 'eie Pääst- ja <em', 'eie Päästja <em'), updated_at = UTC_TIMESTAMP()
WHERE id = 287 AND document_id = 9 AND LOCATE(BINARY 'eie Pääst- ja <em', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'eie pääst ja jee', 'eie päästja jee'), updated_at = UTC_TIMESTAMP()
WHERE id = 287 AND document_id = 9 AND LOCATE(BINARY 'eie pääst ja jee', BINARY search_text) > 0;

-- 1973/16 PREESTRITEST RAHVAS
UPDATE chapters SET body = REPLACE(body, 'hva väl- ja sel', 'hva välja sel'), updated_at = UTC_TIMESTAMP()
WHERE id = 288 AND document_id = 9 AND LOCATE(BINARY 'hva väl- ja sel', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'hva väl ja sel', 'hva välja sel'), updated_at = UTC_TIMESTAMP()
WHERE id = 288 AND document_id = 9 AND LOCATE(BINARY 'hva väl ja sel', BINARY search_text) > 0;

-- 1973/18 TAASLEITUD PATUNE
UPDATE chapters SET body = REPLACE(body, 'heb väl- ja. Ag', 'heb välja. Ag'), updated_at = UTC_TIMESTAMP()
WHERE id = 290 AND document_id = 9 AND LOCATE(BINARY 'heb väl- ja. Ag', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'heb väl ja aga', 'heb välja aga'), updated_at = UTC_TIMESTAMP()
WHERE id = 290 AND document_id = 9 AND LOCATE(BINARY 'heb väl ja aga', BINARY search_text) > 0;

-- 1973/19 OSADUS
UPDATE chapters SET body = REPLACE(body, 'oma kir- ja 1. ', 'oma kirja 1. '), updated_at = UTC_TIMESTAMP()
WHERE id = 291 AND document_id = 9 AND LOCATE(BINARY 'oma kir- ja 1. ', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'oli va- ja sed', 'oli vaja sed'), updated_at = UTC_TIMESTAMP()
WHERE id = 291 AND document_id = 9 AND LOCATE(BINARY 'oli va- ja sed', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'üüd oli va ja seda te', 'üüd oli vaja seda te'), updated_at = UTC_TIMESTAMP()
WHERE id = 291 AND document_id = 9 AND LOCATE(BINARY 'üüd oli va ja seda te', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'oma kir ja 1 s', 'oma kirja 1 s'), updated_at = UTC_TIMESTAMP()
WHERE id = 291 AND document_id = 9 AND LOCATE(BINARY 'oma kir ja 1 s', BINARY search_text) > 0;

-- 1973/20 JEESUS TEAB
UPDATE chapters SET body = REPLACE(body, ' on va- ja ett', ' on vaja ett'), updated_at = UTC_TIMESTAMP()
WHERE id = 292 AND document_id = 9 AND LOCATE(BINARY ' on va- ja ett', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'eid väl- ja oma', 'eid välja oma'), updated_at = UTC_TIMESTAMP()
WHERE id = 292 AND document_id = 9 AND LOCATE(BINARY 'eid väl- ja oma', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'eid väl ja oma', 'eid välja oma'), updated_at = UTC_TIMESTAMP()
WHERE id = 292 AND document_id = 9 AND LOCATE(BINARY 'eid väl ja oma', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'mida on va ja ette võ', 'mida on vaja ette võ'), updated_at = UTC_TIMESTAMP()
WHERE id = 292 AND document_id = 9 AND LOCATE(BINARY 'mida on va ja ette võ', BINARY search_text) > 0;

-- 1973/21 "OTSIGE JEHOOVAT!"
UPDATE chapters SET body = REPLACE(body, ' on va- ja akt', ' on vaja akt'), updated_at = UTC_TIMESTAMP()
WHERE id = 293 AND document_id = 9 AND LOCATE(BINARY ' on va- ja akt', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'va-</em> <em>ja', 'vaja'), updated_at = UTC_TIMESTAMP()
WHERE id = 293 AND document_id = 9 AND LOCATE(BINARY 'va-</em> <em>ja', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, ' on va- ja kii', ' on vaja kii'), updated_at = UTC_TIMESTAMP()
WHERE id = 293 AND document_id = 9 AND LOCATE(BINARY ' on va- ja kii', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'seks on va ja kiirust', 'seks on vaja kiirust'), updated_at = UTC_TIMESTAMP()
WHERE id = 293 AND document_id = 9 AND LOCATE(BINARY 'seks on va ja kiirust', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ike oli va ja teha vi', 'ike oli vaja teha vi'), updated_at = UTC_TIMESTAMP()
WHERE id = 293 AND document_id = 9 AND LOCATE(BINARY 'ike oli va ja teha vi', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'seks on va ja aktiivs', 'seks on vaja aktiivs'), updated_at = UTC_TIMESTAMP()
WHERE id = 293 AND document_id = 9 AND LOCATE(BINARY 'seks on va ja aktiivs', BINARY search_text) > 0;

-- 1973/22 "TEMA SAAB SUUR OLEMA"
UPDATE chapters SET body = REPLACE(body, 'on nende päästja', 'on nende Päästja'), updated_at = UTC_TIMESTAMP()
WHERE id = 294 AND document_id = 9 AND LOCATE(BINARY 'on nende päästja', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'des tõsias- ja, et', 'des tõsiasja, et'), updated_at = UTC_TIMESTAMP()
WHERE id = 294 AND document_id = 9 AND LOCATE(BINARY 'des tõsias- ja, et', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'des tõsias ja et ', 'des tõsiasja et '), updated_at = UTC_TIMESTAMP()
WHERE id = 294 AND document_id = 9 AND LOCATE(BINARY 'des tõsias ja et ', BINARY search_text) > 0;

-- 1974/2 SURMAST ELLU
UPDATE chapters SET body = REPLACE(body, 'võtma oma päästjaks', 'võtma oma Päästjaks'), updated_at = UTC_TIMESTAMP()
WHERE id = 298 AND document_id = 10 AND LOCATE(BINARY 'võtma oma päästjaks', BINARY body) > 0;

-- 1974/3 JUMALA KOGUDUS KORINTOSES
UPDATE chapters SET body = REPLACE(body, 'lla kur- ja teg', 'lla kurja teg'), updated_at = UTC_TIMESTAMP()
WHERE id = 299 AND document_id = 10 AND LOCATE(BINARY 'lla kur- ja teg', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ujunesid kutsuma', 'ujunesid kuri:kurja kutsuma'), updated_at = UTC_TIMESTAMP()
WHERE id = 299 AND document_id = 10 AND LOCATE(BINARY 'ujunesid kutsuma', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'lla kur ja teg', 'lla kurja teg'), updated_at = UTC_TIMESTAMP()
WHERE id = 299 AND document_id = 10 AND LOCATE(BINARY 'lla kur ja teg', BINARY search_text) > 0;

-- 1974/4 JUMALA KOGUDUSE ISELOOMUSTUS
UPDATE chapters SET body = REPLACE(body, 'tunnistanud oma päästjaks', 'tunnistanud oma Päästjaks'), updated_at = UTC_TIMESTAMP()
WHERE id = 300 AND document_id = 10 AND LOCATE(BINARY 'tunnistanud oma päästjaks', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'üks vahemees Jumala', 'üks Vahemees Jumala'), updated_at = UTC_TIMESTAMP()
WHERE id = 300 AND document_id = 10 AND LOCATE(BINARY 'üks vahemees Jumala', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'iis kur- ja kui', 'iis kurja kui'), updated_at = UTC_TIMESTAMP()
WHERE id = 300 AND document_id = 10 AND LOCATE(BINARY 'iis kur- ja kui', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'jutleda kustutam', 'jutleda kuri:kurja kustutam'), updated_at = UTC_TIMESTAMP()
WHERE id = 300 AND document_id = 10 AND LOCATE(BINARY 'jutleda kustutam', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'iis kur ja kui', 'iis kurja kui'), updated_at = UTC_TIMESTAMP()
WHERE id = 300 AND document_id = 10 AND LOCATE(BINARY 'iis kur ja kui', BINARY search_text) > 0;

-- 1974/5 ARMU JA RAHU
UPDATE chapters SET body = REPLACE(body, CHAR(13 USING utf8mb4), '')
WHERE id = 301 AND document_id = 10 AND LOCATE(CHAR(13 USING utf8mb4), body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ese kir- ja Tes', 'ese kirja Tes'), updated_at = UTC_TIMESTAMP()
WHERE id = 301 AND document_id = 10 AND LOCATE(BINARY 'ese kir- ja Tes', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, CONCAT('on <span class="page-mark" title="Lehekülg 51">51</span> &#92;- 51 -</p>', CHAR(10 USING utf8mb4), '<p><em>Armu ja rahu</em></p>', CHAR(10 USING utf8mb4), '<p>vaja endi'), 'on <span class="page-mark" title="Lehekülg 51">51</span> vaja endi'), updated_at = UTC_TIMESTAMP()
WHERE id = 301 AND document_id = 10 AND LOCATE(BINARY CONCAT('on <span class="page-mark" title="Lehekülg 51">51</span> &#92;- 51 -</p>', CHAR(10 USING utf8mb4), '<p><em>Armu ja rahu</em></p>', CHAR(10 USING utf8mb4), '<p>vaja endi'), BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ese kir ja tes', 'ese kirja tes'), updated_at = UTC_TIMESTAMP()
WHERE id = 301 AND document_id = 10 AND LOCATE(BINARY 'ese kir ja tes', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' 51 armu ja rahu', ''), updated_at = UTC_TIMESTAMP()
WHERE id = 301 AND document_id = 10 AND LOCATE(BINARY ' 51 armu ja rahu', BINARY search_text) > 0;

-- 1974/7 KRISTUSE KOGUDUSE ÜKSMEEL
UPDATE chapters SET body = REPLACE(body, ' ja väl- ja sur', ' ja välja sur'), updated_at = UTC_TIMESTAMP()
WHERE id = 303 AND document_id = 10 AND LOCATE(BINARY ' ja väl- ja sur', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, ' et otse- kui tem', ' et otsekui tem'), updated_at = UTC_TIMESTAMP()
WHERE id = 303 AND document_id = 10 AND LOCATE(BINARY ' et otse- kui tem', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' et otse kui tem', ' et otsekui tem'), updated_at = UTC_TIMESTAMP()
WHERE id = 303 AND document_id = 10 AND LOCATE(BINARY ' et otse kui tem', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' ja väl ja sur', ' ja välja sur'), updated_at = UTC_TIMESTAMP()
WHERE id = 303 AND document_id = 10 AND LOCATE(BINARY ' ja väl ja sur', BINARY search_text) > 0;

-- 1974/10 JUMALAOTSIJAD
UPDATE chapters SET body = REPLACE(body, 'eil va- ja vet', 'eil vaja vet'), updated_at = UTC_TIMESTAMP()
WHERE id = 306 AND document_id = 10 AND LOCATE(BINARY 'eil va- ja vet', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'on meil va ja vett ka', 'on meil vaja vett ka'), updated_at = UTC_TIMESTAMP()
WHERE id = 306 AND document_id = 10 AND LOCATE(BINARY 'on meil va ja vett ka', BINARY search_text) > 0;

-- 1974/11 KRISTUS, MEIE TARKUS JA ÕIGUS
UPDATE chapters SET body = REPLACE(body, 'Kristus oma päästjaks', 'Kristus oma Päästjaks'), updated_at = UTC_TIMESTAMP()
WHERE id = 307 AND document_id = 10 AND LOCATE(BINARY 'Kristus oma päästjaks', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'usaldab oma loojat', 'usaldab oma Loojat'), updated_at = UTC_TIMESTAMP()
WHERE id = 307 AND document_id = 10 AND LOCATE(BINARY 'usaldab oma loojat', BINARY body) > 0;

-- 1974/13 KRISTUS, MEIE LUNASTUS
UPDATE chapters SET body = REPLACE(body, 'inimestele on tulnud lunastaja', 'inimestele on tulnud Lunastaja'), updated_at = UTC_TIMESTAMP()
WHERE id = 309 AND document_id = 10 AND LOCATE(BINARY 'inimestele on tulnud lunastaja', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'Jeesust kui lunastajat', 'Jeesust kui Lunastajat'), updated_at = UTC_TIMESTAMP()
WHERE id = 309 AND document_id = 10 AND LOCATE(BINARY 'Jeesust kui lunastajat', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'me tõeline lunastaja', 'me tõeline Lunastaja'), updated_at = UTC_TIMESTAMP()
WHERE id = 309 AND document_id = 10 AND LOCATE(BINARY 'me tõeline lunastaja', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'oma lunastajale', 'oma Lunastajale'), updated_at = UTC_TIMESTAMP()
WHERE id = 309 AND document_id = 10 AND LOCATE(BINARY 'oma lunastajale', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, ' mu lunasta- ja ela', ' mu Lunastaja ela'), updated_at = UTC_TIMESTAMP()
WHERE id = 309 AND document_id = 10 AND LOCATE(BINARY ' mu lunasta- ja ela', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'lunastama:lunasta:lunastab:lunastanud:lunastas:lunastatakse:lunastatud', 'lunastama:lunastab:lunastanud:lunastas:lunastatakse:lunastatud'), updated_at = UTC_TIMESTAMP()
WHERE id = 309 AND document_id = 10 AND LOCATE(BINARY 'lunastama:lunasta:lunastab:lunastanud:lunastas:lunastatakse:lunastatud', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, ' mu lunasta ja ela', ' mu lunastaja ela'), updated_at = UTC_TIMESTAMP()
WHERE id = 309 AND document_id = 10 AND LOCATE(BINARY ' mu lunasta ja ela', BINARY search_text) > 0;

-- 1974/14 OLULINE TULEVIKU TARVIS
UPDATE chapters SET body = REPLACE(body, 'ega Sidki- ja pöö', 'ega Sidkija pöö'), updated_at = UTC_TIMESTAMP()
WHERE id = 310 AND document_id = 10 AND LOCATE(BINARY 'ega Sidki- ja pöö', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ega sidki ja pöö', 'ega sidkija pöö'), updated_at = UTC_TIMESTAMP()
WHERE id = 310 AND document_id = 10 AND LOCATE(BINARY 'ega sidki ja pöö', BINARY search_text) > 0;

-- 1974/17 SUUR MUUDATUS
UPDATE chapters SET body = REPLACE(body, 'nam kur- ja van', 'nam kurja van'), updated_at = UTC_TIMESTAMP()
WHERE id = 313 AND document_id = 10 AND LOCATE(BINARY 'nam kur- ja van', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'nam kur ja van', 'nam kurja van'), updated_at = UTC_TIMESTAMP()
WHERE id = 313 AND document_id = 10 AND LOCATE(BINARY 'nam kur ja van', BINARY search_text) > 0;

-- 1974/18 "TAEVAST SÜNDIS ÄKITSELT KOHIN"
UPDATE chapters SET body = REPLACE(body, 'in, otse- kui ole', 'in, otsekui ole'), updated_at = UTC_TIMESTAMP()
WHERE id = 314 AND document_id = 10 AND LOCATE(BINARY 'in, otse- kui ole', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ud. Va- ja ole', 'ud. Vaja ole'), updated_at = UTC_TIMESTAMP()
WHERE id = 314 AND document_id = 10 AND LOCATE(BINARY 'ud. Va- ja ole', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'sa, Po- ja, Pü', 'sa, Poja, Pü'), updated_at = UTC_TIMESTAMP()
WHERE id = 314 AND document_id = 10 AND LOCATE(BINARY 'sa, Po- ja, Pü', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'lgi väl- ja jät', 'lgi välja jät'), updated_at = UTC_TIMESTAMP()
WHERE id = 314 AND document_id = 10 AND LOCATE(BINARY 'lgi väl- ja jät', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'lgi väl ja jät', 'lgi välja jät'), updated_at = UTC_TIMESTAMP()
WHERE id = 314 AND document_id = 10 AND LOCATE(BINARY 'lgi väl ja jät', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'elt isa po ja püha va', 'elt isa poja püha va'), updated_at = UTC_TIMESTAMP()
WHERE id = 314 AND document_id = 10 AND LOCATE(BINARY 'elt isa po ja püha va', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'vutatud va ja oleks m', 'vutatud vaja oleks m'), updated_at = UTC_TIMESTAMP()
WHERE id = 314 AND document_id = 10 AND LOCATE(BINARY 'vutatud va ja oleks m', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'hin otse kui ole', 'hin otsekui ole'), updated_at = UTC_TIMESTAMP()
WHERE id = 314 AND document_id = 10 AND LOCATE(BINARY 'hin otse kui ole', BINARY search_text) > 0;

-- 1974/19 "PÖÖRDUGE TAGASI!"
UPDATE chapters SET body = REPLACE(body, 'ise va-jadust.</p', 'ise vajadust.</p'), updated_at = UTC_TIMESTAMP()
WHERE id = 315 AND document_id = 10 AND LOCATE(BINARY 'ise va-jadust.</p', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'eid lähema-le lõp', 'eid lähemale lõp'), updated_at = UTC_TIMESTAMP()
WHERE id = 315 AND document_id = 10 AND LOCATE(BINARY 'eid lähema-le lõp', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'eid lähema le lõp', 'eid lähemale lõp'), updated_at = UTC_TIMESTAMP()
WHERE id = 315 AND document_id = 10 AND LOCATE(BINARY 'eid lähema le lõp', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ise va jadust ini', 'ise vajadust ini'), updated_at = UTC_TIMESTAMP()
WHERE id = 315 AND document_id = 10 AND LOCATE(BINARY 'ise va jadust ini', BINARY search_text) > 0;

-- 1974/20 "KAS SA TAHAD?"
UPDATE chapters SET body = REPLACE(body, 'kooliõpeta- ja', 'kooliõpetaja'), updated_at = UTC_TIMESTAMP()
WHERE id = 316 AND document_id = 10 AND LOCATE(BINARY 'kooliõpeta- ja', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'när kooliõpeta ja tho', 'när kooliõpetaja tho'), updated_at = UTC_TIMESTAMP()
WHERE id = 316 AND document_id = 10 AND LOCATE(BINARY 'när kooliõpeta ja tho', BINARY search_text) > 0;

-- 1974/21 PILK JUMALA ARMASTUSELE TAAVETI ARMASTUSE KAUDU
UPDATE chapters SET body = REPLACE(body, 'kui oma päästjasse', 'kui oma Päästjasse'), updated_at = UTC_TIMESTAMP()
WHERE id = 317 AND document_id = 10 AND LOCATE(BINARY 'kui oma päästjasse', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'uli po- ja Joo', 'uli poja Joo'), updated_at = UTC_TIMESTAMP()
WHERE id = 317 AND document_id = 10 AND LOCATE(BINARY 'uli po- ja Joo', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 't sauli po ja joonata', 't sauli poja joonata'), updated_at = UTC_TIMESTAMP()
WHERE id = 317 AND document_id = 10 AND LOCATE(BINARY 't sauli po ja joonata', BINARY search_text) > 0;

-- 1974/23 TÕDE JA ARMASTUS
UPDATE chapters SET body = REPLACE(body, 'kui pühakiri on tekkinud', 'kui Pühakiri on tekkinud'), updated_at = UTC_TIMESTAMP()
WHERE id = 319 AND document_id = 10 AND LOCATE(BINARY 'kui pühakiri on tekkinud', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ise kir- ja lõp', 'ise kirja lõp'), updated_at = UTC_TIMESTAMP()
WHERE id = 319 AND document_id = 10 AND LOCATE(BINARY 'ise kir- ja lõp', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ise kir ja lõp', 'ise kirja lõp'), updated_at = UTC_TIMESTAMP()
WHERE id = 319 AND document_id = 10 AND LOCATE(BINARY 'ise kir ja lõp', BINARY search_text) > 0;

-- 1974/24 AVATUD KODUTEE
UPDATE chapters SET body = REPLACE(body, '2). Eksi- ja olu', '2). Eksija olu'), updated_at = UTC_TIMESTAMP()
WHERE id = 320 AND document_id = 10 AND LOCATE(BINARY '2). Eksi- ja olu', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'les Jesa- ja. Ko', 'les Jesaja. Ko'), updated_at = UTC_TIMESTAMP()
WHERE id = 320 AND document_id = 10 AND LOCATE(BINARY 'les Jesa- ja. Ko', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'les jesa ja kod', 'les jesaja kod'), updated_at = UTC_TIMESTAMP()
WHERE id = 320 AND document_id = 10 AND LOCATE(BINARY 'les jesa ja kod', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 's 2 eksi ja olu', 's 2 eksija olu'), updated_at = UTC_TIMESTAMP()
WHERE id = 320 AND document_id = 10 AND LOCATE(BINARY 's 2 eksi ja olu', BINARY search_text) > 0;

-- 1974/25 SUUR VALGUS
UPDATE chapters SET body = REPLACE(body, 'meie lunastaja Jeesuse', 'meie Lunastaja Jeesuse'), updated_at = UTC_TIMESTAMP()
WHERE id = 321 AND document_id = 10 AND LOCATE(BINARY 'meie lunastaja Jeesuse', BINARY body) > 0;

-- 1975/1 EESKUJULIK ALGUS
UPDATE chapters SET body = REPLACE(body, 'ka vahemees üks', 'ka Vahemees üks'), updated_at = UTC_TIMESTAMP()
WHERE id = 322 AND document_id = 11 AND LOCATE(BINARY 'ka vahemees üks', BINARY body) > 0;

-- 1975/2 JUMALA TEGU
UPDATE chapters SET body = REPLACE(body, '12.01.1975.a. - 10 -', '12.01.1975.a.'), updated_at = UTC_TIMESTAMP()
WHERE id = 323 AND document_id = 11 AND LOCATE(BINARY '12.01.1975.a. - 10 -', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, '1 1975 a 10 jeesus ', '1 1975 a jeesus '), updated_at = UTC_TIMESTAMP()
WHERE id = 323 AND document_id = 11 AND LOCATE(BINARY '1 1975 a 10 jeesus ', BINARY search_text) > 0;

-- 1975/5 KOLM RISTI KOLGATAL
UPDATE chapters SET body = REPLACE(body, 'va-</em> <em>ja', 'vaja'), updated_at = UTC_TIMESTAMP()
WHERE id = 326 AND document_id = 11 AND LOCATE(BINARY 'va-</em> <em>ja', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'meeleparanda- ja', 'meeleparandaja'), updated_at = UTC_TIMESTAMP()
WHERE id = 326 AND document_id = 11 AND LOCATE(BINARY 'meeleparanda- ja', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ate hä-äled. Ja', 'ate hääled. Ja'), updated_at = UTC_TIMESTAMP()
WHERE id = 326 AND document_id = 11 AND LOCATE(BINARY 'ate hä-äled. Ja', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'meeleparanda ja', 'meeleparandaja'), updated_at = UTC_TIMESTAMP()
WHERE id = 326 AND document_id = 11 AND LOCATE(BINARY 'meeleparanda ja', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ujal on va ja täita k', 'ujal on vaja täita k'), updated_at = UTC_TIMESTAMP()
WHERE id = 326 AND document_id = 11 AND LOCATE(BINARY 'ujal on va ja täita k', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ate hä äled ja ', 'ate hääled ja '), updated_at = UTC_TIMESTAMP()
WHERE id = 326 AND document_id = 11 AND LOCATE(BINARY 'ate hä äled ja ', BINARY search_text) > 0;

-- 1975/6 ÜLESTÕUSMISE ÜLLATUS
UPDATE chapters SET body = REPLACE(body, 'aga pühakirja seletus', 'aga Pühakirja seletus'), updated_at = UTC_TIMESTAMP()
WHERE id = 327 AND document_id = 11 AND LOCATE(BINARY 'aga pühakirja seletus', BINARY body) > 0;

-- 1975/9 KOGUDUS JA KODU
UPDATE chapters SET body = REPLACE(body, 'ate arma-stuse juu', 'ate armastuse juu'), updated_at = UTC_TIMESTAMP()
WHERE id = 330 AND document_id = 11 AND LOCATE(BINARY 'ate arma-stuse juu', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ate arma stuse juu', 'ate armastuse juu'), updated_at = UTC_TIMESTAMP()
WHERE id = 330 AND document_id = 11 AND LOCATE(BINARY 'ate arma stuse juu', BINARY search_text) > 0;

-- 1975/11 SÕNAKUULMINE
UPDATE chapters SET body = REPLACE(body, 'alluvad looja seadustele', 'alluvad Looja seadustele'), updated_at = UTC_TIMESTAMP()
WHERE id = 332 AND document_id = 11 AND LOCATE(BINARY 'alluvad looja seadustele', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ase Jesa- ja kau', 'ase Jesaja kau'), updated_at = UTC_TIMESTAMP()
WHERE id = 332 AND document_id = 11 AND LOCATE(BINARY 'ase Jesa- ja kau', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ase jesa ja kau', 'ase jesaja kau'), updated_at = UTC_TIMESTAMP()
WHERE id = 332 AND document_id = 11 AND LOCATE(BINARY 'ase jesa ja kau', BINARY search_text) > 0;

-- 1975/12 OHVRI KOLMEKORDNE MÕJU
UPDATE chapters SET body = REPLACE(body, 'Jumala vaim on', 'Jumala Vaim on'), updated_at = UTC_TIMESTAMP()
WHERE id = 333 AND document_id = 11 AND LOCATE(BINARY 'Jumala vaim on', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ud. Eksi- ja lei', 'ud. Eksija lei'), updated_at = UTC_TIMESTAMP()
WHERE id = 333 AND document_id = 11 AND LOCATE(BINARY 'ud. Eksi- ja lei', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'või palveta- ja pil', 'või palvetaja pil'), updated_at = UTC_TIMESTAMP()
WHERE id = 333 AND document_id = 11 AND LOCATE(BINARY 'või palveta- ja pil', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'või palveta ja pil', 'või palvetaja pil'), updated_at = UTC_TIMESTAMP()
WHERE id = 333 AND document_id = 11 AND LOCATE(BINARY 'või palveta ja pil', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'nud eksi ja lei', 'nud eksija lei'), updated_at = UTC_TIMESTAMP()
WHERE id = 333 AND document_id = 11 AND LOCATE(BINARY 'nud eksi ja lei', BINARY search_text) > 0;

-- 1975/13 UUS ARUSAAMINE JUMALA ARMASTUSEST
UPDATE chapters SET body = REPLACE(body, 'nud kir- ja, mi', 'nud kirja, mi'), updated_at = UTC_TIMESTAMP()
WHERE id = 334 AND document_id = 11 AND LOCATE(BINARY 'nud kir- ja, mi', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ala arma-stus mei', 'ala armastus mei'), updated_at = UTC_TIMESTAMP()
WHERE id = 334 AND document_id = 11 AND LOCATE(BINARY 'ala arma-stus mei', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'rg:kired kirjuta', 'rg:kired kiri:kirja kirjuta'), updated_at = UTC_TIMESTAMP()
WHERE id = 334 AND document_id = 11 AND LOCATE(BINARY 'rg:kired kirjuta', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'nud kir ja mis', 'nud kirja mis'), updated_at = UTC_TIMESTAMP()
WHERE id = 334 AND document_id = 11 AND LOCATE(BINARY 'nud kir ja mis', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ala arma stus mei', 'ala armastus mei'), updated_at = UTC_TIMESTAMP()
WHERE id = 334 AND document_id = 11 AND LOCATE(BINARY 'ala arma stus mei', BINARY search_text) > 0;

-- 1975/14 UUS ARUSAAMINE JUMALA KARISTUSEST
UPDATE chapters SET body = REPLACE(body, 'ead vil- ja ei ', 'ead vilja ei '), updated_at = UTC_TIMESTAMP()
WHERE id = 335 AND document_id = 11 AND LOCATE(BINARY 'ead vil- ja ei ', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'viimses viskama:', 'viimses vili:vilja viskama:'), updated_at = UTC_TIMESTAMP()
WHERE id = 335 AND document_id = 11 AND LOCATE(BINARY 'viimses viskama:', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ead vil ja ei ', 'ead vilja ei '), updated_at = UTC_TIMESTAMP()
WHERE id = 335 AND document_id = 11 AND LOCATE(BINARY 'ead vil ja ei ', BINARY search_text) > 0;

-- 1975/15 EBAÕIGED KAALUD
UPDATE chapters SET body = REPLACE(body, 'Jumala vaimu mõju', 'Jumala Vaimu mõju'), updated_at = UTC_TIMESTAMP()
WHERE id = 336 AND document_id = 11 AND LOCATE(BINARY 'Jumala vaimu mõju', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'nud va- ja kõr', 'nud vaja kõr'), updated_at = UTC_TIMESTAMP()
WHERE id = 336 AND document_id = 11 AND LOCATE(BINARY 'nud va- ja kõr', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'i olnud va ja kõrvald', 'i olnud vaja kõrvald'), updated_at = UTC_TIMESTAMP()
WHERE id = 336 AND document_id = 11 AND LOCATE(BINARY 'i olnud va ja kõrvald', BINARY search_text) > 0;

-- 1975/17 JUMALA ÜLISTUS LÕIKUSPÜHAL
UPDATE chapters SET body = REPLACE(body, 'ale vil- ja, vi', 'ale vilja, vi'), updated_at = UTC_TIMESTAMP()
WHERE id = 338 AND document_id = 11 AND LOCATE(BINARY 'ale vil- ja, vi', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'viljaväl-<span class="page-mark" title="Lehekülg 160">160</span> ja ees', 'viljavälja <span class="page-mark" title="Lehekülg 160">160</span> ees'), updated_at = UTC_TIMESTAMP()
WHERE id = 338 AND document_id = 11 AND LOCATE(BINARY 'viljaväl-<span class="page-mark" title="Lehekülg 160">160</span> ja ees', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'uni viljaväl ja ees', 'uni viljavälja ees'), updated_at = UTC_TIMESTAMP()
WHERE id = 338 AND document_id = 11 AND LOCATE(BINARY 'uni viljaväl ja ees', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ale vil ja vii', 'ale vilja vii'), updated_at = UTC_TIMESTAMP()
WHERE id = 338 AND document_id = 11 AND LOCATE(BINARY 'ale vil ja vii', BINARY search_text) > 0;

-- 1975/19 JUMALA KARI
UPDATE chapters SET body = REPLACE(body, 'Taeva ja maa loojal', 'Taeva ja maa Loojal'), updated_at = UTC_TIMESTAMP()
WHERE id = 340 AND document_id = 11 AND LOCATE(BINARY 'Taeva ja maa loojal', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'ala kar- ja!" M', 'ala karja!" M'), updated_at = UTC_TIMESTAMP()
WHERE id = 340 AND document_id = 11 AND LOCATE(BINARY 'ala kar- ja!" M', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'kar-</em> <em>ja', 'karja'), updated_at = UTC_TIMESTAMP()
WHERE id = 340 AND document_id = 11 AND LOCATE(BINARY 'kar-</em> <em>ja', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'dab kar- ja toi', 'dab karja toi'), updated_at = UTC_TIMESTAMP()
WHERE id = 340 AND document_id = 11 AND LOCATE(BINARY 'dab kar- ja toi', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ne tähendab kar ja toitmist ka', 'ne tähendab karja toitmist ka'), updated_at = UTC_TIMESTAMP()
WHERE id = 340 AND document_id = 11 AND LOCATE(BINARY 'ne tähendab kar ja toitmist ka', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'dab kar ja toi', 'dab karja toi'), updated_at = UTC_TIMESTAMP()
WHERE id = 340 AND document_id = 11 AND LOCATE(BINARY 'dab kar ja toi', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ala kar ja mid', 'ala karja mid'), updated_at = UTC_TIMESTAMP()
WHERE id = 340 AND document_id = 11 AND LOCATE(BINARY 'ala kar ja mid', BINARY search_text) > 0;

-- 1975/21 PÖÖRDUMINE VALGUSE POOLE
UPDATE chapters SET body = REPLACE(body, 'se. Palveta- ja koh', 'se. Palvetaja koh'), updated_at = UTC_TIMESTAMP()
WHERE id = 342 AND document_id = 11 AND LOCATE(BINARY 'se. Palveta- ja koh', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'sse palveta ja koh', 'sse palvetaja koh'), updated_at = UTC_TIMESTAMP()
WHERE id = 342 AND document_id = 11 AND LOCATE(BINARY 'sse palveta ja koh', BINARY search_text) > 0;

-- 1975/22 "TA TULI"
UPDATE chapters SET body = REPLACE(body, 'nud Pääst- ja. Va', 'nud Päästja. Va'), updated_at = UTC_TIMESTAMP()
WHERE id = 343 AND document_id = 11 AND LOCATE(BINARY 'nud Pääst- ja. Va', BINARY body) > 0;
UPDATE chapters SET body = REPLACE(body, 'oma Po- ja sün', 'oma Poja sün'), updated_at = UTC_TIMESTAMP()
WHERE id = 343 AND document_id = 11 AND LOCATE(BINARY 'oma Po- ja sün', BINARY body) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'ale oma po ja sünnipä', 'ale oma poja sünnipä'), updated_at = UTC_TIMESTAMP()
WHERE id = 343 AND document_id = 11 AND LOCATE(BINARY 'ale oma po ja sünnipä', BINARY search_text) > 0;
UPDATE chapters SET search_text = REPLACE(search_text, 'nud pääst ja van', 'nud päästja van'), updated_at = UTC_TIMESTAMP()
WHERE id = 343 AND document_id = 11 AND LOCATE(BINARY 'nud pääst ja van', BINARY search_text) > 0;

COMMIT;
