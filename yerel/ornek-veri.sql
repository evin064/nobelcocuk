-- Sadece yerel önizleme içindir. Canlı veritabanında ÇALIŞTIRMAYIN.
-- Ana sayfanın boş görünmemesi için gereken tabloları örnek verilerle oluşturur.
-- Kullanım: mysql -u root ncyayinlari_ < yerel/ornek-veri.sql

SET NAMES utf8;

CREATE TABLE IF NOT EXISTS ip_kontrol (
	ipAdres VARCHAR(45) PRIMARY KEY,
	durum TINYINT DEFAULT 1,
	guvenlikDuzeyi INT DEFAULT 0,
	tarih INT DEFAULT 0
) DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

DROP TABLE IF EXISTS hatalar;
CREATE TABLE hatalar (
	id INT AUTO_INCREMENT PRIMARY KEY,
	hataTuru VARCHAR(20), hataSayfasi TEXT, hataIslemi VARCHAR(100), uye VARCHAR(50),
	hataMesaji TEXT, tarih DATE, saat TIME, ipAdres VARCHAR(45)
) DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

DROP TABLE IF EXISTS kategoriler;
CREATE TABLE kategoriler (
	id INT AUTO_INCREMENT PRIMARY KEY,
	kategori VARCHAR(100), seoUrl VARCHAR(100), ustKategori INT DEFAULT 0, durum TINYINT DEFAULT 1, ozellikler VARCHAR(255) DEFAULT ''
) DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

DROP TABLE IF EXISTS ozellikler;
CREATE TABLE ozellikler (
	id INT AUTO_INCREMENT PRIMARY KEY, ozellik VARCHAR(100), deger TEXT, cins VARCHAR(20) DEFAULT '', filtre TINYINT DEFAULT 0
) DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;
INSERT INTO ozellikler (id, ozellik, deger, cins, filtre) VALUES (1, 'Tema', '', 'checkbox', 1);

DROP TABLE IF EXISTS ozellik_deger;
CREATE TABLE ozellik_deger (
	id INT AUTO_INCREMENT PRIMARY KEY, ozellik INT, deger VARCHAR(100)
) DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;
INSERT INTO ozellik_deger (ozellik, deger) VALUES
(1, 'Aile'), (1, 'Alfabe-Harfler'), (1, 'Arkadaşlık'), (1, 'Başarmak'), (1, 'Bilim'),
(1, 'Bilişim'), (1, 'Bilişsel Kavramlar'), (1, 'Boyama'), (1, 'Doğa'), (1, 'Duygular'),
(1, 'Hayvanlar'), (1, 'Macera'), (1, 'Masal'), (1, 'Oyun'), (1, 'Sağlık');

-- Canlıdaki yapı: tek kök kategori (Çocuk Kitapları), altında yaş grupları
INSERT INTO kategoriler (id, kategori, seoUrl, ustKategori, ozellikler) VALUES
(1, 'Çocuk Kitapları', 'cocuk-kitaplari', 0, '1'),
(2, '0-2 Yaş', '0-2-yas', 1, '1'),
(3, '3+ Yaş', '3-yas', 1, '1'),
(4, '4+ Yaş', '4-yas', 1, '1'),
(5, '5+ Yaş', '5-yas', 1, '1'),
(6, '8+ Yaş', '8-yas', 1, '1'),
(7, 'Genç', 'genc', 1, '1');

DROP TABLE IF EXISTS olculer;
CREATE TABLE olculer (id INT PRIMARY KEY, yuzde INT DEFAULT 0) DEFAULT CHARSET=utf8;
INSERT INTO olculer VALUES (1, 0);

DROP TABLE IF EXISTS urunler;
CREATE TABLE urunler (
	id INT AUTO_INCREMENT PRIMARY KEY,
	seoUrl VARCHAR(150), baslik VARCHAR(200), rights_baslik VARCHAR(200), aciklama TEXT, rights_aciklama TEXT,
	video VARCHAR(255) DEFAULT '', fiyat DECIMAL(10,2) DEFAULT 0, satisFiyati DECIMAL(10,2) DEFAULT 0, indirimOrani INT DEFAULT 0,
	olculer INT DEFAULT 1, kategori INT, marka INT DEFAULT 0, yazarlar VARCHAR(100) DEFAULT '', cizerler VARCHAR(100) DEFAULT '',
	barkod VARCHAR(30) DEFAULT '', ozellikler TEXT, sesliKitap TINYINT DEFAULT 0, disLink VARCHAR(255) DEFAULT '#',
	bag VARCHAR(100) DEFAULT '', kitaptan TINYINT DEFAULT 0, stok INT DEFAULT 10,
	yeni TINYINT DEFAULT 0, yakinda TINYINT DEFAULT 0, oneCikar TINYINT DEFAULT 0, durum TINYINT DEFAULT 1,
	arama TEXT, rights TINYINT DEFAULT 0
) DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;
INSERT INTO urunler (id, seoUrl, baslik, aciklama, kategori, yeni, yakinda, oneCikar, barkod) VALUES
(1, 'benim-gibi-farkli', 'Benim Gibi Farklı', '<p>Dünyayı değiştiren farklı düşünen insanların ilham veren hikayeleri. Farklı olmanın ne kadar güzel olduğunu keşfedin.</p>', 8, 1, 0, 1, '9786050000011'),
(2, 'nam-nam-sekiller', 'Nam Nam Şekiller', '<p>Lezzetli yiyeceklerle şekilleri öğrenen minikler için eğlenceli ve dokunsal bir ilk kitap.</p>', 7, 1, 0, 1, '9786050000028'),
(3, 'ponpon-vizildayan-dusuncelerini-yavaslatiyor', 'Ponpon Vızıldayan Düşüncelerini Yavaşlatıyor', '<p>Küçük çocuklar için dikkat ve sakinleşme üzerine sevimli bir tavşanın öyküsü.</p>', 5, 1, 0, 1, '9786050000035'),
(4, 'orman-hepimizin', 'Orman Hepimizin', '<p>Ormandaki canlıların birlikte yaşamayı öğrendiği, doğa sevgisini büyüten rengarenk bir hikaye.</p>', 2, 1, 0, 1, '9786050000042'),
(5, 'dijital-oyun-tasarimi', 'Dijital Oyun Tasarımı', '<p>Sıfırdan oyunlar oluşturmak isteyen meraklı çocuklar için adım adım kodlama rehberi.</p>', 6, 1, 0, 1, '9786050000059'),
(6, '4-sinif-okuma-seti', '4. Sınıf Okuma Seti', '<p>Dördüncü sınıf öğrencileri için seçilmiş, okuma alışkanlığı kazandıran kitaplardan oluşan set.</p>', 6, 0, 1, 0, '9786050000066'),
(7, 'buyuk-orumcek-ve-cam-bilye', 'Büyük Örümcek ve Cam Bilye', '<p>Şapkalı bir örümceğin bulduğu sihirli cam bilyenin peşinden giden bir macera.</p>', 4, 0, 1, 1, '9786050000073'),
(8, 'bes-duyu', 'Beş Duyu', '<p>Görme, işitme, koklama, tatma ve dokunma duyularını oyunlarla keşfeden etkinlik kitabı.</p>', 6, 0, 0, 0, '9786050000080'),
(9, 'plastik-uzmani-ol', 'Plastik Uzmanı Ol', '<p>Plastiğin hikayesini öğrenip geri dönüşümün kahramanı olmaya hazır mısın?</p>', 2, 0, 0, 0, '9786050000097'),
(10, 'sardalyalarin-dansi', 'Sardalyaların Dansı', '<p>Denizin derinliklerinde dans eden sardalyaların neşeli masalı.</p>', 3, 0, 0, 0, '9786050000103'),
(11, 'carpisan-arabalar', 'Çarpışan Arabalar', '<p>Lunaparkta başlayan, kahkahalarla dolu bir arkadaşlık macerası.</p>', 4, 0, 0, 0, '9786050000110'),
(12, 'merakli-omur-colyak-hastaligiyla-tanisiyor', 'Meraklı Ömür Çölyak Hastalığıyla Tanışıyor', '<p>Ömür, arkadaşının beslenme düzenini merak ediyor ve çölyak hastalığını öğreniyor.</p>', 5, 0, 0, 0, '9786050000127'),
(13, 'gule-gule-bezler', 'Güle Güle Bezler', '<p>Tuvalet eğitimine başlayan minikler için eğlenceli ve cesaretlendirici bir resimli kitap.</p>', 7, 0, 0, 0, '9786050000134'),
(14, 'artik-materyallerden-etkinlik-kitabi', 'Artık Materyallerden Etkinlik Kitabı', '<p>Evdeki artık malzemelerle yapılacak yaratıcı ve eğlenceli etkinlikler.</p>', 6, 0, 0, 0, '9786050000141'),
(15, 'uykusuz-fare', 'Uykusuz Fare', '<p>Bir türlü uyuyamayan küçük farenin gece boyunca yaşadığı tatlı hikaye.</p>', 1, 0, 0, 0, '9786050000158'),
(16, 'islak-ve-nemli', 'Islak ve Nemli', '<p>Suyun ve nemin doğadaki yolculuğunu anlatan bilim kitabı.</p>', 2, 0, 0, 0, '9786050000165'),
(17, 'kagit-gemi', 'Kağıt Gemi', '<p>Kağıttan bir gemiyle denize açılan cesur farenin hayal dolu yolculuğu.</p>', 1, 0, 0, 0, '9786050000172'),
(18, 'uyku-vakti', 'Uyku Vakti', '<p>Gün bitip uyku vakti geldiğinde çocukları sakinleştiren yumuşacık bir hikaye.</p>', 8, 0, 0, 0, '9786050000189'),
(19, 'bahcede-bir-gun', 'Bahçede Bir Gün', '<p>Arkadaşlarıyla bahçede oynayan çocukların renkli ve neşeli günü.</p>', 1, 0, 0, 0, '9786050000196');

-- Yaş grubu (kategori), tema (ozellik 1) ve fiyat
UPDATE urunler SET kategori=6, ozellikler='[1=Duygular,Arkadaşlık]', fiyat=260, satisFiyati=182, indirimOrani=30 WHERE id=1;
UPDATE urunler SET kategori=2, ozellikler='[1=Bilişsel Kavramlar,Alfabe-Harfler]', satisFiyati=63 WHERE id=2;
UPDATE urunler SET kategori=4, ozellikler='[1=Duygular,Hayvanlar]', satisFiyati=126 WHERE id=3;
UPDATE urunler SET kategori=5, ozellikler='[1=Doğa,Hayvanlar]', fiyat=280, satisFiyati=196, indirimOrani=30 WHERE id=4;
UPDATE urunler SET kategori=7, ozellikler='[1=Bilişim,Oyun]', satisFiyati=252 WHERE id=5;
UPDATE urunler SET kategori=6, ozellikler='[1=Başarmak]', satisFiyati=448 WHERE id=6;
UPDATE urunler SET kategori=5, ozellikler='[1=Macera,Arkadaşlık]', satisFiyati=147 WHERE id=7;
UPDATE urunler SET kategori=3, ozellikler='[1=Bilim,Bilişsel Kavramlar]', satisFiyati=168 WHERE id=8;
UPDATE urunler SET kategori=6, ozellikler='[1=Doğa,Bilim]', satisFiyati=91 WHERE id=9;
UPDATE urunler SET kategori=4, ozellikler='[1=Masal,Hayvanlar]', satisFiyati=134 WHERE id=10;
UPDATE urunler SET kategori=3, ozellikler='[1=Macera,Oyun]', satisFiyati=84 WHERE id=11;
UPDATE urunler SET kategori=5, ozellikler='[1=Sağlık,Arkadaşlık]', satisFiyati=157 WHERE id=12;
UPDATE urunler SET kategori=2, ozellikler='[1=Başarmak,Aile]', satisFiyati=72 WHERE id=13;
UPDATE urunler SET kategori=3, ozellikler='[1=Boyama,Oyun]', fiyat=270, satisFiyati=189, indirimOrani=30 WHERE id=14;
UPDATE urunler SET kategori=3, ozellikler='[1=Aile,Hayvanlar]', fiyat=169, satisFiyati=118, indirimOrani=30 WHERE id=15;
UPDATE urunler SET kategori=5, ozellikler='[1=Bilim,Doğa]', satisFiyati=143 WHERE id=16;
UPDATE urunler SET kategori=4, ozellikler='[1=Macera,Masal]', satisFiyati=109 WHERE id=17;
UPDATE urunler SET kategori=2, ozellikler='[1=Aile,Duygular]', satisFiyati=96 WHERE id=18;
UPDATE urunler SET kategori=3, ozellikler='[1=Arkadaşlık,Oyun]', satisFiyati=121 WHERE id=19;
-- Fiziksel bilgiler (hayalîdir): cilt türü, sayfa sayısı, ebat. 18 ve 19 bilerek boş: bilgisi girilmemiş kitap
-- Canlıda numaralar farklı olabilir; config/book3d.php özellikleri adıyla eşleştirir.
INSERT INTO ozellikler (id, ozellik, deger) VALUES (2, 'Kapak', ''), (3, 'Sayfa Sayısı', ''), (4, 'Ebatı', '');
UPDATE urunler SET ozellikler=CONCAT(ozellikler, '[2=Ciltli][3=32][4=22x29]') WHERE id=1;
UPDATE urunler SET ozellikler=CONCAT(ozellikler, '[2=Ciltli][3=14][4=18x16,5]') WHERE id=2;
UPDATE urunler SET ozellikler=CONCAT(ozellikler, '[2=Ciltsiz][3=32][4=21x27]') WHERE id=3;
UPDATE urunler SET ozellikler=CONCAT(ozellikler, '[2=Ciltli][3=48][4=21x27]') WHERE id=4;
UPDATE urunler SET ozellikler=CONCAT(ozellikler, '[2=Ciltsiz][3=250][4=15x23,5]') WHERE id=5;
UPDATE urunler SET ozellikler=CONCAT(ozellikler, '[2=Ciltsiz][3=32][4=24x24]') WHERE id=7;
UPDATE urunler SET ozellikler=CONCAT(ozellikler, '[2=Ciltsiz][3=100][4=22x22]') WHERE id=8;
UPDATE urunler SET ozellikler=CONCAT(ozellikler, '[2=Ciltli][3=128][4=17x25]') WHERE id=9;
UPDATE urunler SET ozellikler=CONCAT(ozellikler, '[2=Ciltsiz][3=40][4=23x24]') WHERE id=10;
UPDATE urunler SET ozellikler=CONCAT(ozellikler, '[2=Ciltli][3=32][4=29x21]') WHERE id=11;
UPDATE urunler SET ozellikler=CONCAT(ozellikler, '[2=Ciltsiz][3=36][4=22x22]') WHERE id=12;
UPDATE urunler SET ozellikler=CONCAT(ozellikler, '[2=Ciltsiz][3=24][4=16,5x16,5]') WHERE id=13;
UPDATE urunler SET ozellikler=CONCAT(ozellikler, '[2=Ciltsiz][3=160][4=17x23]') WHERE id=14;
UPDATE urunler SET ozellikler=CONCAT(ozellikler, '[2=Ciltli][3=250][4=22x23]') WHERE id=15;
UPDATE urunler SET ozellikler=CONCAT(ozellikler, '[2=Ciltsiz][3=64][4=19x27]') WHERE id=16;
UPDATE urunler SET ozellikler=CONCAT(ozellikler, '[2=Ciltli][3=40][4=24x24]') WHERE id=17;
-- Arama için: başlığın tiresiz seo hali (controller/aramaYap.php bu sütunda arar)
UPDATE urunler SET arama=REPLACE(seoUrl, '-', '');

-- Rights (yabancı yayıncılara lisans) için örnek kitaplar: İngilizce başlık ve tanıtım
UPDATE urunler SET rights=1, rights_baslik='Different Like Me', rights_aciklama='<p>Inspiring stories of people who changed the world by thinking differently. A warm celebration of being yourself and discovering how wonderful it is to be different.</p>' WHERE id=1;
UPDATE urunler SET rights=1, rights_baslik='Yum Yum Shapes', rights_aciklama='<p>A tasty touch-and-feel first book that introduces little ones to shapes through their favourite foods.</p>' WHERE id=2;
UPDATE urunler SET rights=1, rights_baslik='Pompom Slows Down Her Buzzing Thoughts', rights_aciklama='<p>A gentle story about a little rabbit who learns to calm her busy mind. A warm first guide to attention and mindfulness for young children.</p>' WHERE id=3;
UPDATE urunler SET rights=1, rights_baslik='The Forest Belongs to Us All', rights_aciklama='<p>A colourful tale in which the creatures of the forest learn to live together, nurturing a lifelong love of nature.</p>' WHERE id=4;
UPDATE urunler SET rights=1, rights_baslik='The Big Spider and the Glass Marble', rights_aciklama='<p>An adventure that follows a spider in a hat and the magical glass marble it finds one sunny morning.</p>' WHERE id=7;
UPDATE urunler SET rights=1, rights_baslik='Become a Plastic Expert', rights_aciklama='<p>Discover the story of plastic, from the factory to the ocean, and get ready to become a recycling hero.</p>' WHERE id=9;
UPDATE urunler SET rights=1, rights_baslik='The Dance of the Sardines', rights_aciklama='<p>A lyrical underwater story about friendship, courage and the joy of moving together.</p>' WHERE id=10;
UPDATE urunler SET rights=1, rights_baslik='Curious Omer Meets Celiac Disease', rights_aciklama='<p>A heart-warming story that helps children understand celiac disease and life with a gluten-free diet.</p>' WHERE id=12;
UPDATE urunler SET rights=1, rights_baslik='Bye-Bye Nappies', rights_aciklama='<p>A cheerful and practical story that helps toddlers say goodbye to nappies, one small step at a time.</p>' WHERE id=13;
UPDATE urunler SET rights=1, rights_baslik='The Sleepless Mouse', rights_aciklama='<p>A cosy bedtime story about a little mouse who just cannot fall asleep, and the friends who help him.</p>' WHERE id=15;
UPDATE urunler SET rights=1, rights_baslik='The Paper Boat', rights_aciklama='<p>A tiny paper boat sets sail on a big journey of imagination across puddles, rivers and dreams.</p>' WHERE id=17;
UPDATE urunler SET rights=1, rights_baslik='A Day in the Garden', rights_aciklama='<p>A joyful day in the garden full of friends, games and discoveries, celebrating that every child is different.</p>' WHERE id=19;

DROP TABLE IF EXISTS urun_resimler;
CREATE TABLE urun_resimler (
	id INT AUTO_INCREMENT PRIMARY KEY, urun INT, resim VARCHAR(100), sira INT DEFAULT 0, durum TINYINT DEFAULT 1
) DEFAULT CHARSET=utf8;
INSERT INTO urun_resimler (urun, resim, sira) VALUES
(1, '112325', 0), (2, '113469', 0), (3, '115036', 0), (4, '119612', 0),
(5, '120694', 0), (6, '125841', 0), (7, '101578', 0), (8, '136487', 0),
(9, '137549', 0), (10, '142909', 0), (11, '145091', 0), (12, '150457', 0),
(13, '163781', 0), (14, '167215', 0), (15, '172465', 0), (16, '174768', 0),
(17, '130582', 0), (18, '175171', 0), (19, '148590', 0);

-- "Kitabın İçinden" bölümü için demo iç sayfa görselleri
INSERT INTO urun_resimler (urun, resim, sira)
SELECT u.id, g.resim, g.sira
FROM urunler u
JOIN (
	SELECT 0 AS grup, '153424' AS resim, 1 AS sira UNION ALL SELECT 0, '159308', 2 UNION ALL SELECT 0, '166483', 3 UNION ALL
	SELECT 1, '155778', 1 UNION ALL SELECT 1, '173529', 2 UNION ALL SELECT 1, '164720', 3 UNION ALL
	SELECT 2, '174050', 1 UNION ALL SELECT 2, '159634', 2 UNION ALL SELECT 2, '163015', 3
) g ON g.grup = u.id % 3;

DROP TABLE IF EXISTS sayfa_gorseller_icerik;
CREATE TABLE sayfa_gorseller_icerik (
	id INT AUTO_INCREMENT PRIMARY KEY, seoUrl VARCHAR(150), url VARCHAR(255) DEFAULT '', gorsel TINYINT DEFAULT 1, durum TINYINT DEFAULT 1
) DEFAULT CHARSET=utf8;
INSERT INTO sayfa_gorseller_icerik (seoUrl, url) VALUES ('okula-hazirlik-seti', ''), ('o-gun', '');

DROP TABLE IF EXISTS video;
CREATE TABLE video (
	id INT PRIMARY KEY, adres VARCHAR(255), baslik VARCHAR(200), aciklama TEXT, gorsel VARCHAR(100)
) DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;
INSERT INTO video VALUES (1, 'https://www.youtube.com/channel/UCr45J6rRKaiZXTzxAfucsuA', 'Lizzy ve Bulut',
	'Lizzy ve Bulut, çocuklara hayal gücünün sınır tanımadığını hatırlatan sıcak bir dostluk hikayesi. Hemen izle, bu güzel maceraya sen de katıl!', '1773408422.jpg');

DROP TABLE IF EXISTS blog_yorumlar;
CREATE TABLE blog_yorumlar (
	id INT AUTO_INCREMENT PRIMARY KEY, blogId INT, isim VARCHAR(120), yorum TEXT, durum TINYINT DEFAULT 1
) DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

DROP TABLE IF EXISTS blog_yazilar;
CREATE TABLE blog_yazilar (
	id INT AUTO_INCREMENT PRIMARY KEY, baslik VARCHAR(200), seoUrl VARCHAR(200), aciklama TEXT,
	blog MEDIUMTEXT, urun VARCHAR(100) DEFAULT '', tag VARCHAR(500) DEFAULT '', arama TEXT,
	olusturmaTarihi DATETIME, durum TINYINT DEFAULT 1
) DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;
INSERT INTO blog_yazilar (id, baslik, seoUrl, aciklama, blog, urun, tag, olusturmaTarihi) VALUES
(1, 'Çocuklarda Okuma Alışkanlığı Nasıl Kazandırılır?', 'cocuklarda-okuma-aliskanligi',
	'<p>Okuma alışkanlığı küçük yaşta, keyifli rutinlerle başlar.</p>',
	'<p>Günde on dakikalık birlikte okuma, çocuğunuzla aranızdaki bağı güçlendirir. Yaşına uygun, resimli kitaplarla başlayın; seçimi mümkün olduğunca çocuğun yapması motivasyonu artırır.</p>',
	'2,13', 'Okuma Alışkanlığı,Erken Çocukluk', '2026-03-12 10:00:00'),
(2, 'Doğa ve Bilim Temalı Kitaplar Neden Önemli?', 'doga-ve-bilim-temali-kitaplar',
	'<p>Merakı besleyen kitaplar çocukların dünyayı anlamasına yardım eder.</p>',
	'<p>Bilim ve doğa temalı kitaplar çocuklarda gözlem, soru sorma ve neden-sonuç ilişkisi kurma becerilerini destekler.</p>',
	'4,9', 'Doğa,Bilim', '2026-04-05 10:00:00'),
(3, 'Masalların Çocuk Gelişimindeki Etkisi', 'masallarin-cocuk-gelisimindeki-etkisi',
	'<p>Masallar hayal gücünü ve empatiyi geliştirir.</p>',
	'<p>Masallar çocuklara duyguları adlandırmayı, başkalarının bakış açısını anlamayı ve zorluklarla başa çıkmayı öğretir. Tekrarlanan okumalar güven verir.</p>',
	'1', 'Çocuk Gelişimi,Masal', '2026-05-28 10:00:00'),
(4, 'Resim Yapmak Neden Önemlidir?', 'resim-yapmak-neden-onemlidir',
	'<p>Resim, çocukların kendini ifade etmesinin en doğal yoludur.</p>',
	'<p>Renk, çizgi ve kompozisyonla çocuklar sözcüklerin yetmediği yerde duygularını paylaşır. Resim etkinlikleri ince motor gelişimi de destekler.</p>',
	'14', 'Sanat,Etkinlik', '2026-06-14 10:00:00');

UPDATE urunler SET video='https://www.youtube.com/channel/UCr45J6rRKaiZXTzxAfucsuA' WHERE id IN (1,4);
UPDATE urunler SET video='https://www.youtube.com/channel/UCr45J6rRKaiZXTzxAfucsuA' WHERE id IN (2,9);

DROP TABLE IF EXISTS blog_resim;
CREATE TABLE blog_resim (id INT AUTO_INCREMENT PRIMARY KEY, blogId INT, kod VARCHAR(100)) DEFAULT CHARSET=utf8;
INSERT INTO blog_resim (blogId, kod) VALUES
(1, '101934827534626'), (2, '105106384931292'), (3, '106870785629435'), (4, '108164842593530');

DROP TABLE IF EXISTS is_ortaklari;
CREATE TABLE is_ortaklari (id INT AUTO_INCREMENT PRIMARY KEY, baslik VARCHAR(100), logo VARCHAR(100)) DEFAULT CHARSET=utf8;
INSERT INTO is_ortaklari (baslik, logo) VALUES
('APA', 'apa.jpg'), ('DK', 'dk.jpg'), ('Familius', 'familius.jpg'), ('Free Spirit', 'free-spirit.jpg'),
('Kalandraka', 'kalandraka.jpg'), ('Magination Press', 'magination-press.jpg'), ('Mango', 'mango.jpg'), ('Wiley', 'wiley.jpg');


-- Yazarlar ve çizerler (isimler hayalîdir; kişi fotoğrafı yerine site ikonu kullanılır)
DROP TABLE IF EXISTS yazarlar;
CREATE TABLE yazarlar (
	id INT AUTO_INCREMENT PRIMARY KEY, isim VARCHAR(150), seo VARCHAR(150), gorsel VARCHAR(150) DEFAULT '', aciklama TEXT,
	yazar TINYINT DEFAULT 0, cizer TINYINT DEFAULT 0, durum TINYINT DEFAULT 1
) DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;
INSERT INTO yazarlar (id, isim, seo, gorsel, aciklama, yazar, cizer) VALUES
(1, 'Örnek Yazar 1', 'ornek-yazar-1', '../../templates/images/nobelcocukIkon.png', '<p>Yerel önizleme için örnek yazar biyografisi.</p>', 1, 0),
(2, 'Örnek Yazar 2', 'ornek-yazar-2', '../../templates/images/nobelcocukIkon.png', '<p>Yerel önizleme için örnek yazar biyografisi.</p>', 1, 0),
(3, 'Örnek Yazar-Çizer', 'ornek-yazar-cizer', '../../templates/images/nobelcocukIkon.png', '<p>Hem yazan hem resimleyen örnek kişi.</p>', 1, 1),
(4, 'Örnek Çizer', 'ornek-cizer', '../../templates/images/nobelcocukIkon.png', '<p>Yerel önizleme için örnek çizer biyografisi.</p>', 0, 1);
-- Kimlikler ",1," biçiminde tutulur (view/yazar.php böyle arar)
UPDATE urunler SET yazarlar=CONCAT(',', id % 3 + 1, ','), cizerler=CONCAT(',', id % 2 + 3, ',');

DROP TABLE IF EXISTS markalar;
CREATE TABLE markalar (
	id INT AUTO_INCREMENT PRIMARY KEY, marka VARCHAR(100), seoUrl VARCHAR(100), durum TINYINT DEFAULT 1
) DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;
INSERT INTO markalar (id, marka, seoUrl) VALUES (1, 'Nobel Çocuk', 'nobel-cocuk'), (2, 'Örnek Marka', 'ornek-marka');
UPDATE urunler SET marka=IF(id % 4 = 0, 2, 1);
