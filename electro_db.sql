-- phpMyAdmin SQL Dump
-- version 5.1.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 14, 2022 at 03:38 AM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `electro_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `laptops`
--

CREATE TABLE `laptops` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `details` longtext NOT NULL,
  `brand` varchar(255) NOT NULL,
  `color` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `is_new` varchar(255) NOT NULL,
  `current_price` varchar(255) NOT NULL,
  `old_price` varchar(255) NOT NULL,
  `discount_percent` varchar(255) NOT NULL,
  `photo` varchar(255) NOT NULL,
  `photo_2` varchar(255) NOT NULL,
  `photo_3` varchar(255) NOT NULL,
  `photo_4` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `laptops`
--

INSERT INTO `laptops` (`id`, `name`, `category`, `description`, `details`, `brand`, `color`, `status`, `is_new`, `current_price`, `old_price`, `discount_percent`, `photo`, `photo_2`, `photo_3`, `photo_4`) VALUES
(17, 'Noutbuk HP Omen 15-DH1037UR (363Z9EA)', 'laptops', 'Parametrlər\r\nİstehsalçı\r\nHP\r\nProcessor\r\nMəlumat yoxdur\r\nProcessorun kodu\r\nMəlumat yoxdur\r\nModel\r\nOmen 15-DH1037UR\r\nProcessorun takt tezliyi\r\nMəlumat yoxdur\r\nEkranın diaqonalı\r\n15.6\"\r\nEkran keyfiyyətinin göstəricisi\r\n1920 x 1080\r\nMonitor Tezlik\r\nMəlumat yoxdur\r\nOperativ yaddaş\r\n16 Gb\r\nSSD\r\n512 GB\r\nVideo kartının növü\r\nMəlumat yoxdur\r\nVideo kartın cipseti\r\nMəlumat yoxdur\r\nVideo kartın həcmi\r\nMəlumat yoxdur\r\nƏməliyyat sistemi\r\nFreedos\r\nWi-fi\r\nVar\r\nHDMI\r\nVar\r\nOptik drive\r\nYox\r\nSensorlu ekran\r\nYox\r\n360 dərəcə fırlanma\r\nYox\r\nÇəkisi\r\nMəlumat yoxddur\r\nUSB\r\nUSB-C 1X, USB 3.0 3X\r\nVəziyyət\r\nMəlumat yoxdur\r\nRəngi\r\nQara\r\nHDD\r\n1 Tb\r\nKlaviatura\r\nMəlumat yoxdur\r\nLAN\r\nVar\r\nKateqoriya\r\nMəlumat yoxddur\r\nMonitor tezliyi\r\nMəlumat yoxdur\r\nVideo kartın çipseti\r\nMəlumat yoxdur\r\nProsessor\r\nCore i9\r\nProsessorun kodu\r\n10885H\r\nProsessorun takt tezliyi\r\n2.4 GHz - 5.3 GHz\r\nVideokartın növü\r\nXarici NVIDIA\r\nVideokartın çipseti\r\nGeForce RTX 2080\r\nVideokartın həcmi\r\n8 GB\r\nÇəki\r\n2.65 kq', 'Parametrlər\r\nİstehsalçı\r\nHP\r\nProcessor\r\nMəlumat yoxdur\r\nProcessorun kodu\r\nMəlumat yoxdur\r\nModel\r\nOmen 15-DH1037UR\r\nProcessorun takt tezliyi\r\nMəlumat yoxdur\r\nEkranın diaqonalı\r\n15.6\"\r\nEkran keyfiyyətinin göstəricisi\r\n1920 x 1080\r\nMonitor Tezlik\r\nMəlumat yoxdur\r\nOperativ yaddaş\r\n16 Gb\r\nSSD\r\n512 GB\r\nVideo kartının növü\r\nMəlumat yoxdur\r\nVideo kartın cipseti\r\nMəlumat yoxdur\r\nVideo kartın həcmi\r\nMəlumat yoxdur\r\nƏməliyyat sistemi\r\nFreedos\r\nWi-fi\r\nVar\r\nHDMI\r\nVar\r\nOptik drive\r\nYox\r\nSensorlu ekran\r\nYox\r\n360 dərəcə fırlanma\r\nYox\r\nÇəkisi\r\nMəlumat yoxddur\r\nUSB\r\nUSB-C 1X, USB 3.0 3X\r\nVəziyyət\r\nMəlumat yoxdur\r\nRəngi\r\nQara\r\nHDD\r\n1 Tb\r\nKlaviatura\r\nMəlumat yoxdur\r\nLAN\r\nVar\r\nKateqoriya\r\nMəlumat yoxddur\r\nMonitor tezliyi\r\nMəlumat yoxdur\r\nVideo kartın çipseti\r\nMəlumat yoxdur\r\nProsessor\r\nCore i9\r\nProsessorun kodu\r\n10885H\r\nProsessorun takt tezliyi\r\n2.4 GHz - 5.3 GHz\r\nVideokartın növü\r\nXarici NVIDIA\r\nVideokartın çipseti\r\nGeForce RTX 2080\r\nVideokartın həcmi\r\n8 GB\r\nÇəki\r\n2.65 kq', 'HP', 'Black', 'in_stock', '', '5999', '6999', '', '5b2bbfb23e2791415418db0534533b1e.jpg', 'bc04c1a11dae9a1ae3be1877f1fb6c20.jpg', '39a6d6e380a0f786afd90582ecb986cd.jpg', '510f6bac291057beacb93174cde886f8.jpg'),
(18, 'Noutbuk MSI Raider GE76 17 i9-12900HK/64/SSD 2TB/RTX 3080Ti 16/Win11Pro', 'laptops', '---', 'İstehsalçı\r\nMSI\r\nProcessor\r\nMəlumat yoxdur\r\nProcessorun kodu\r\nMəlumat yoxdur\r\nModel\r\nRAIDER GE76 17\r\nProcessorun takt tezliyi\r\nMəlumat yoxdur\r\nEkranın diaqonalı\r\n17.3\"\r\nEkran keyfiyyətinin göstəricisi\r\n3840 x 2160\r\nMonitor Tezlik\r\nMəlumat yoxdur\r\nOperativ yaddaş\r\n16 Gb\r\nSSD\r\n2 TB\r\nVideo kartının növü\r\nMəlumat yoxdur\r\nVideo kartın cipseti\r\nMəlumat yoxdur\r\nVideo kartın həcmi\r\nMəlumat yoxdur\r\nƏməliyyat sistemi\r\nWindows 11 Pro\r\nWi-fi\r\nVar\r\nHDMI\r\nVar\r\nOptik drive\r\nYox\r\nSensorlu ekran\r\nYox\r\n360 dərəcə fırlanma\r\nYox\r\nÇəkisi\r\nMəlumat yoxddur\r\nUSB\r\nUSB 3.2\r\nVəziyyət\r\nMəlumat yoxdur\r\nRəngi\r\nTitanium Blue\r\nHDD\r\nYox\r\nKlaviatura\r\nАнглийский\r\nLAN\r\nVar\r\nKateqoriya\r\nOyun\r\nMonitor tezliyi\r\n120 Hz\r\nVideo kartın çipseti\r\nMəlumat yoxdur\r\nProsessor\r\nCore i9\r\nProsessorun kodu\r\n12900HK\r\nProsessorun takt tezliyi\r\n1.8 GHz-5 GHz\r\nVideokartın növü\r\nXarici NVIDIA\r\nVideokartın çipseti\r\nGeForce RTX 3050Ti\r\nVideokartın həcmi\r\n16 GB\r\nÇəki\r\n3.016 kq', 'MSI', 'Black', 'in_stock', '', '11499', '13000', '', '7744b60da11f1193f8ba8d3c8030d994.jpg', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `phones`
--

CREATE TABLE `phones` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `details` longtext NOT NULL,
  `brand` varchar(255) NOT NULL,
  `color` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `is_new` varchar(255) NOT NULL,
  `current_price` varchar(255) NOT NULL,
  `old_price` varchar(255) NOT NULL,
  `discount_percent` varchar(255) NOT NULL,
  `photo` varchar(255) NOT NULL,
  `photo_2` varchar(255) NOT NULL,
  `photo_3` varchar(255) NOT NULL,
  `photo_4` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `phones`
--

INSERT INTO `phones` (`id`, `name`, `category`, `description`, `details`, `brand`, `color`, `status`, `is_new`, `current_price`, `old_price`, `discount_percent`, `photo`, `photo_2`, `photo_3`, `photo_4`) VALUES
(1, 'Samsung Galaxy S22 Ultra (SM-S908B) - Green', 'phones', '---', 'Parametrlər\r\n4G\r\nVar\r\nSIM kartların sayı\r\n2\r\nİstehsalçı\r\nSamsung\r\nƏsas kamera\r\n108 MP + 10 MP + 10 MP + 12 MP\r\nEkran\r\n6.8\"\r\nNüvə sayı\r\n8\r\nDispley növü\r\nDynamic AMOLED 2X\r\nNFC\r\nVar\r\nÖlçülər\r\n163.3 × 77.9 × 8.9 mm\r\nGörüntü imkanı\r\n1440 × 3088\r\nSimsiz enerji\r\nVar\r\nSim kartın növü\r\nNano sim\r\nBatareyanın həcmi\r\n5000 mAh\r\nProsessorun növü\r\nExynos 2200 (4 nm)\r\nÖn kamera\r\n40 MP\r\nİstehsal ili\r\n2022\r\n3G\r\nVar\r\nİdarəetmə növü\r\nMəlumat yoxdur\r\nDaxili yaddaş\r\n256 GB\r\nOperativ yaddaş\r\n12 GB\r\nKorpusun materialı\r\nАлюминий и стекло\r\nƏməliyyat sistemi\r\nAndroid\r\nZəmanət\r\nMəlumat yoxdur\r\nƏ.S. versiyası\r\nMəlumat yoxdur\r\nÖn fləş\r\nYox\r\nBarmaq izi oxuyucu\r\nDispleydə\r\nÇəki\r\n228 q\r\nŞəbəkə\r\n5G\r\nEkran görüntüsü\r\nMəlumat yoxdur\r\nAvtofokus Ön Kamera\r\nVar\r\nProsessorun adı\r\nExynos\r\nÇıxarıla bilən batareya\r\nYox\r\nGöz tanıma funksiyası\r\nYox\r\nİnfraqırmızı port\r\nYox\r\nZoom (şəkil)\r\n100x-ə qədər\r\nKomplektasiya\r\nMəlumat yoxdur\r\nFormat\r\nMəlumat yoxdur\r\nVideo formatı\r\n8K / 4K / 1080p / 720p\r\nTozkeçirməzlik\r\nVar\r\nAkselerometr\r\nVar\r\nProsessor tezliyi\r\n2.8 GHz\r\nQulaqlıq interfeysi\r\nUSB Type-C\r\nAvtofokus əsas kamera\r\nVar\r\nYaddaş (Operativ/Daxili)\r\nMəlumat yoxdur\r\nBarometr\r\nVar\r\nGiroskop\r\nVar\r\nEkran rənglərinin sayı\r\n16 mln\r\nBluetooth versiyası\r\n5.2\r\nVideo icazəsi və kadr tezliyi\r\n8K - 720p, 24-960 kadr/s\r\nMusiqi dinləyərkən iş vaxtı\r\n81 saatadək\r\nSuyadavamlılıq\r\nVar\r\nYaddaş kartı dəstəyi\r\nYox\r\nZərbəyədavamlılıq\r\nYox\r\nBatareya Növü\r\nLi-Ion\r\nOptik sabitləşmə\r\nVar\r\nVideo asta çəkiliş\r\nVar\r\nZoom (video)\r\n100x-ə qədər\r\nİşıq sensoru\r\nVar\r\nEnerji toplama növü\r\nUSB Type-C\r\nQorunma dərəcəsi\r\nIP68\r\nRəng\r\nYaşıl\r\nYaxınlaşdırma sensoru\r\nVar\r\nBildiriş LED Göstəricisi\r\nYox\r\nSürətli enerji yığma\r\nVar\r\nÜz tanıma\r\nVar\r\nÖzəlliklər\r\nHDR10+; Dolby Vision; ekran yeniləməsinin tezliyi 120 Hz\r\nEnerji yığma gücü\r\n45 Vt\r\nƏməliyyat sistemin versiyası\r\nAndroid 12', 'Samsung', 'Green', 'in_stock', '', '3099', '', '', '2d1ba71a2a83b70a5394bda192b68f03.jpg', '', '', ''),
(2, 'iPhone 13 PRO MAX 1TB - Alpine Green', 'phones', 'iPhone 13 Pro Max 1TB modeli ilə daha öncə sahib olmadığınız imkanlardan faydalanacaqsınız. Yeni Apple smartfonu ağlasığmaz gücə, tükənməyən enerjiyə və maksimum yaddaşa sahibdir.\r\n\r\nGörünüş və Ekran\r\nSmartfon unikal Alpine Green rəngində təqdim edilib. Paslanmayan poladdan hazırlanan parlaq çərçivə sayəsində smartfon premium görünüşə sahibdir. Ön panel möhkəm Ceramic Shield materialı ilə qorunur. Bu innovativ material sayəsində ekranın zərbələrə davamlılığı 4 qat artırılıb. Arxa panel mat şüşə ilə örtülüb. Smartfon əldə rahat yerləşir. Korpusda istifadə edilən materiallar, parlaq və toxunuşlara həssas displey sayəsində cihazı əlinizdən buraxmaq istəməyəcəksiniz. IP68 qorunma dərəcəsinə sahib iPhone Pro Max suya və toza qarşı davamlıdır.\r\n\r\n6.7 düymlü OLED displey işıqlandırmadan asılı olmayaraq görüntünü parlaq ötürür. Yeni iPhone 13 Pro modellərində ilk dəfədir ki, ProMotion texnologiyası istifadə edilir. İzlədiyiniz kontentdən asılı olaraq ekran tezliyi avtomatik olaraq 10-120 Hz arası dəyişir. Görüntü üçün yüksək detallıq lazım olanda tezlik 120 Hz qaldırılır. Smartfonu adi rejimdə istifadə etdiyiniz zaman isə ekran tezliyi azalır. Nəticədə, smartfon enerjini daha səmərəli sərf edir.\r\n\r\nMəhsuldarlıq və Avtonomluq\r\niPhone 13 Pro Max smartfonunun gücü yeni Apple A15 Bionic çipi sayəsində artırılıb. 6 nüvəli mərkəzi prosessor sistem proseslərini, enerjinin sərf edilməsini, kamera və üz tanıma sistemlərinin işini optimallaşdırır. 5 nüvəli qrafik prosessor sayəsində iPhone 13 Pro Max digər smartfonlarla müqayisədə qrafikanı 50% daha sürətli emal edir. iOS 15 əməliyyat sistemi interfeysin stabilliyini və çevikliyini təmin edir. Sözügedən model iPhone modelləri arasinda ən böyük daxili yaddaşa sahibdir. Təqdim edilən 1 TB istənilən məlumatın saxlanılması üçün kifayət edir. iPhone-na hətta HD keyfiyyətində film yükləyə bilərsiniz.\r\n\r\niPhone 12 Pro Max ilə müqayisədə yeni modelin avtonom işləmə müddəti 2.5 saat artırılıb. 4373 mAh həcmli batareya aktiv istifadə üçün nəzərdə tutulub. Cihazın enerjisi 95 saatadək fasiləsiz musiqi dinləmək üçün kifayət edir.\r\n\r\nKameralar\r\nApple iPhone 13 Pro Max modelini daha güclü kameralarla təchiz edilib. Yenilənmiş 77 mm telefoto kamera 3X optik zoom-a sahibdir. Bu xüsusiyyət sayəsində makro rejimdə çəkiliş edə bilərsiniz. Beləliklə, cihaza əlavə makro kamera yerləşdirməyə ehtiyac qalmır. 12 meqapikselli ultra geniş bucaqli kamera avtofokusa sahibdir. Avtofokusun köməkliyi ilə smartfonu çəkiliş obyektindən 2 sm aralıqda tutsanız belə yüksək detallığa sahib kadrlar əldə edəcəksiniz.\r\n\r\niPhone 13 Pro Max köməkliyi ilə mükəmməl qrup şəkilləri yaradacaqsınız. \"Smart HDR 4\" rejimi ilə obyektivə düşən hər bir nəfər üçün parlaqlıq və kontrast individual olaraq tənzimlənir. Dəri tonu isə təbii qalır. Nəticədə, daha keyfiyyətli kadrlar əldə edilir.\r\n\r\nApple-dən daha bir yenilik – \"Kinoeffekt\" rejimi. Bu rejim vasitəsilə iPhone 13 Pro Max smartfonuna film çəkmək mümkündür. A15 çipinin alqoritmləri çəkiliş zamanı arxa fona bulanıq effekti tətbiq edir. Bu zaman fokus bir obyektdə cəmlənir. Kadra ikinci obyekt düşən kimi fokus avtomatik olaraq yeni obyektə yönləndirilir. Obyektivin yenilənmiş dizaynı sayəsində ultra geniş kamera makro rejimdə bənzərsiz videolar yarada bilir.', 'Parametrlər\r\nİstehsalçı\r\nApple\r\nƏ.S. versiyası\r\niOS 15\r\nNövü\r\nMəlumat yoxdur\r\nEkran\r\n6.7\"\r\nƏsas kamera\r\n12 MP + 12 MP + 12 MP\r\nÖn kamera\r\n12 MP\r\nKorpusun materialı\r\nMetal və şüşə\r\nƏməliyyat sistemi\r\niOS\r\nNüvə sayı\r\nHexa-core\r\nSIM kartların sayı\r\n1\r\nYaddaş (Operativ/Daxili)\r\n6 GB / 1 ТB\r\nSim kart\r\nMəlumat yoxdur\r\nİdarəetmə növü\r\nSensor\r\nBatareya\r\nMəlumat yoxdur\r\nİstehsal ili\r\n2021\r\nBarmaq izi oxuyucu\r\nYox\r\nGörüntü imkanı\r\n1284 x 2778\r\nOperativ yaddaş\r\n6 GB\r\n3G\r\nVar\r\n4G\r\nVar\r\nNFC\r\nVar\r\nProsessorun növü\r\nApple A15 Bionic (5 nm)\r\nŞəbəkə\r\n5G\r\nDispley növü\r\nSuper Retina XDR OLED\r\nEkran görüntüsü\r\nMəlumat yoxdur\r\nSimsiz enerji\r\nVar\r\nİnfraqırmızı port\r\nYox\r\nGöz tanıma funksiyası\r\nYox\r\nSuyadavamlı\r\nНет информации\r\nToz keçirməz\r\nMəlumat yoxdur\r\nZərbəyədavamlı\r\nMəlumat yoxdur\r\nÜz tanıma\r\nVar\r\nSürətli enerji yığma\r\nVar/20 Vt\r\nÖn fləş\r\nYox\r\nQorunma dərəcəsi\r\nIP68\r\nProsessorun adı\r\nApple\r\nDaxili yaddaş\r\n1 TB\r\nÖlçüləri\r\nMəlumat yoxdur\r\nÇəkisi\r\nMəlumat yoxddur\r\nFormat\r\n19.5:9\r\nProsessor tezliyi\r\nMəlumat yoxdur\r\nYaddaş kartı dəstəyi\r\nYox\r\nGiroskop\r\nVar\r\nİşıq sensoru\r\nVar\r\nYaxınlaşdırma sensoru\r\nVar\r\nVideo formatı\r\n4K \\ 1080p\r\nBluetooth versiyası\r\nBluetooth 5.0\r\nAvtofokus əsas kamera\r\nVar\r\nVideo icazəsi və kadr tezliyi\r\n4K - 1080p \\ 30\\240 k\\s\r\nRəng\r\nALPINE GREEN\r\nEnerji toplama növü\r\nLightning, USB 2.0\r\nQulaqlıq interfeysi\r\nLightning\r\nBatareya Növü\r\nLi-Ion\r\nÇıxarıla bilən batareya\r\nYox\r\nAkselerometr\r\nVar\r\nEkran rənglərinin sayı\r\nMəlumat yoxdur\r\nBarometr\r\nVar\r\nOptik sabitləşmə\r\nVar\r\nZoom (video)\r\nMelumat yoxdur\r\nZoom (şəkil)\r\n3x kimi\r\nAvtofokus Ön Kamera\r\nYox\r\nVideo asta çəkim\r\nMəlumat yoxdur\r\nMusiqi dinləyərkən iş vaxtı\r\n95 saatadək\r\nBildiriş LED Göstəricisi\r\nMəlumat yoxdur\r\nKomplektasiya\r\nLightning Cable; Sim-kart üçün iynə\r\nÖzəlliklər\r\nMəlumat yoxdur\r\nZəmanət\r\nMəlumat yoxdur\r\nSuyadavamlılıq\r\nVar\r\nZərbəyədavamlılıq\r\nYox\r\nBatareyanın həcmi\r\n4373 mAh\r\nSim kartın növü\r\nNano sim\r\nVideo asta çəkiliş\r\n30\\240 k\\s\r\nTozkeçirməzlilik\r\nMəlumat yoxdur\r\nEnerji yığma gücü\r\nMəlumat yoxdur\r\nTozkeçirməzlik\r\nVar\r\nÖlçülər\r\n160.8 x 78.1 x 7.7 mm\r\nÇəki\r\n240 q', 'iPhone', 'Alpine Green', 'in_stock', '', '4669', '', '', '586c9368c60d891257a9318b82c64cbd.jpg', '', '', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `laptops`
--
ALTER TABLE `laptops`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `phones`
--
ALTER TABLE `phones`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `laptops`
--
ALTER TABLE `laptops`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `phones`
--
ALTER TABLE `phones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
