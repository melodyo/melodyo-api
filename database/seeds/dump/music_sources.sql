-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 11, 2020 at 05:24 AM
-- Server version: 5.7.24
-- PHP Version: 7.4.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `melodyo`
--

-- --------------------------------------------------------

--
-- Table structure for table `music_sources`
--

CREATE TABLE `music_sources` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `music_id` bigint(20) UNSIGNED NOT NULL,
  `bitrate` int(10) UNSIGNED NOT NULL,
  `size` int(10) UNSIGNED NOT NULL,
  `format` enum('mp3','flac') COLLATE utf8mb4_unicode_ci NOT NULL,
  `path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `music_sources`
--

INSERT INTO `music_sources` (`id`, `music_id`, `bitrate`, `size`, `format`, `path`, `created_at`, `updated_at`) VALUES
(1, 1, 320, 19085522, 'mp3', '/ali-jafari-pouyan/1-6/music/ali-jafari-pouyan-1-6-2019.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(2, 2, 320, 19235840, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/01-an-der-schnen-blauen-donau.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(3, 3, 320, 9190209, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/02-love-theme.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(4, 4, 320, 9132770, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/03-the-second-waltz-op-99a.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(5, 5, 320, 14376004, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/04-nachtigall-serenade.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(6, 6, 320, 8341770, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/05-my-heart-will-go-on.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(7, 7, 320, 14481595, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/06-and-the-waltz-goes-on.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(8, 8, 320, 14147159, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/07-les-patineurs.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(9, 9, 320, 7191374, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/08-ballade-pour-adeline.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(10, 10, 320, 8885059, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/09-the-rose-arv-10.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(11, 11, 320, 12679118, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/10-my-way.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(12, 12, 320, 6927020, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/11-amazing-grace.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(13, 13, 320, 14226688, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/12-dont-cry-for-me-argentina.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(14, 14, 320, 5894609, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/13-que-sera-sera.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(15, 15, 320, 13218279, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/14-frhlingsstimmenwalzer-live.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(16, 16, 320, 8196473, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/15-waltzing-matilda.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(17, 17, 320, 8557105, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/16-ode-to-joy-final-movement-from-symphony-no9-op125-live.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(18, 18, 320, 16384340, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/17-bolero-m-81.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(19, 19, 320, 7782762, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/18-radetzky-marsch-op-228.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(20, 20, 320, 9241433, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/19-medley-strauss-and-co.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(21, 21, 320, 8801553, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/20-blue-spanish-eyes.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(22, 22, 320, 7716903, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/21-edelweiss.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(23, 23, 320, 9031473, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/22-o-mio-babbino-caro-from-the-opera-gianni-schicchi.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(24, 24, 320, 8401377, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/23-cavalleria-rusticana-intermezzo-sinfonico.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(25, 25, 320, 11084637, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/24-nessun-dorma-turandot-live.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(26, 26, 320, 12400258, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/25-youll-never-walk-alone.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(27, 27, 320, 6431631, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/26-hava-nagila.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(28, 28, 320, 9307272, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/27-cant-help-falling-in-love.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(29, 29, 320, 10279225, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/28-what-a-wonderful-world.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(30, 30, 320, 10109782, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/29-highland-cathedral-live.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(31, 31, 320, 5566465, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/30-well-meet-again.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(32, 32, 320, 7215358, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/31-greensleeves.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(33, 33, 320, 7666780, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/32-romance-anonym-romance-anonyme.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(34, 34, 320, 6961442, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/33-ave-maria.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(35, 35, 320, 12122201, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/34-air-bwv-1068.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(36, 36, 320, 10715780, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/35-time-to-say-goodbye.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(37, 37, 320, 8298869, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/36-schwarze-augen.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(38, 38, 320, 7170380, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/37-auld-lang-syne.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(39, 39, 320, 5174623, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/38-marina-live.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(40, 40, 320, 8975042, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/39-o-fortuna.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(41, 41, 320, 3497657, 'mp3', '/andre-rieu/my-music-my-world-the-very-best-of/music/40-happy-birthday-to-youfor-hes-a-jolly-good-fellow-medley.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(42, 42, 320, 6212821, 'mp3', '/atom-music-audio/wild-planet/music/01-islands.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(43, 43, 320, 7102057, 'mp3', '/atom-music-audio/wild-planet/music/02-the-harmony-of-nature.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(44, 44, 320, 4762505, 'mp3', '/atom-music-audio/wild-planet/music/03-moutains.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(45, 45, 320, 6602596, 'mp3', '/atom-music-audio/wild-planet/music/04-birth-of-a-wildflower.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(46, 46, 320, 5121952, 'mp3', '/atom-music-audio/wild-planet/music/05-waterfall.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(47, 47, 320, 6120888, 'mp3', '/atom-music-audio/wild-planet/music/06-the-herd-arrives.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(48, 48, 320, 5580650, 'mp3', '/atom-music-audio/wild-planet/music/07-sea.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(49, 49, 320, 4621452, 'mp3', '/atom-music-audio/wild-planet/music/08-fish-playing.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(50, 50, 320, 5361227, 'mp3', '/atom-music-audio/wild-planet/music/09-safari.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(51, 51, 320, 5458423, 'mp3', '/atom-music-audio/wild-planet/music/10-blooming-desert.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(52, 52, 320, 6341362, 'mp3', '/atom-music-audio/wild-planet/music/11-over-the-canopy.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(53, 53, 320, 6719615, 'mp3', '/atom-music-audio/wild-planet/music/12-save-our-planet.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(54, 54, 320, 7251903, 'mp3', '/brian-tyler/rambo/music/01-rambo-last-blood.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(55, 55, 320, 7902859, 'mp3', '/brian-tyler/rambo/music/02-the-ranch.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(56, 56, 320, 6482832, 'mp3', '/brian-tyler/rambo/music/03-dusk.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(57, 57, 320, 8106620, 'mp3', '/brian-tyler/rambo/music/04-unmistakable.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(58, 58, 320, 5327179, 'mp3', '/brian-tyler/rambo/music/05-sorrow.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(59, 59, 320, 6271789, 'mp3', '/brian-tyler/rambo/music/06-vengeance-eternal.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(60, 60, 320, 8249775, 'mp3', '/brian-tyler/rambo/music/07-homeward-bound.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(61, 61, 320, 7865240, 'mp3', '/brian-tyler/rambo/music/08-fatalism.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(62, 62, 320, 8861034, 'mp3', '/brian-tyler/rambo/music/09-destination.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(63, 63, 320, 12292495, 'mp3', '/brian-tyler/rambo/music/10-john-and-gabrielle.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(64, 64, 320, 10845305, 'mp3', '/brian-tyler/rambo/music/11-rescue-at-night.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(65, 65, 320, 8513081, 'mp3', '/brian-tyler/rambo/music/12-concussed.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(66, 66, 320, 9935197, 'mp3', '/brian-tyler/rambo/music/13-blood-and-fire.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(67, 67, 320, 15230734, 'mp3', '/brian-tyler/rambo/music/14-outnumbered.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(68, 68, 320, 7936315, 'mp3', '/brian-tyler/rambo/music/15-love-unconditional.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(69, 69, 320, 6438953, 'mp3', '/brian-tyler/rambo/music/16-u-turn.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(70, 70, 320, 9422152, 'mp3', '/brian-tyler/rambo/music/17-because-of-you.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(71, 71, 320, 5130766, 'mp3', '/brian-tyler/rambo/music/18-they-will-come-back.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(72, 72, 320, 12935103, 'mp3', '/brian-tyler/rambo/music/19-we-will-find-him.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(73, 73, 320, 2718081, 'mp3', '/brian-tyler/rambo/music/20-the-tunnels.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(74, 74, 320, 4281262, 'mp3', '/brian-tyler/rambo/music/21-higher-aspirations.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(75, 75, 320, 7481783, 'mp3', '/brian-tyler/rambo/music/22-preparing-for-war.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(76, 76, 320, 6226838, 'mp3', '/brian-tyler/rambo/music/23-sunset.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(77, 77, 320, 8576955, 'mp3', '/brooklyn-duo/senorita/music/brooklyn-duo-senorita-2019.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(78, 78, 320, 7652119, 'mp3', '/dan-romer/skin/music/01-columbus-ohio.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(79, 79, 320, 2678407, 'mp3', '/dan-romer/skin/music/02-permanent-marks.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(80, 80, 320, 2336731, 'mp3', '/dan-romer/skin/music/03-expecting-visitors.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(81, 81, 320, 3067123, 'mp3', '/dan-romer/skin/music/04-a-moment-of-difference.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(82, 82, 320, 7967691, 'mp3', '/dan-romer/skin/music/05-in-a-place-of-prayer.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(83, 83, 320, 2963670, 'mp3', '/dan-romer/skin/music/06-a-word-with-my-son.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(84, 84, 320, 3932283, 'mp3', '/dan-romer/skin/music/07-the-young-folk.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(85, 85, 320, 2246868, 'mp3', '/dan-romer/skin/music/08-the-final-removal.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(86, 86, 320, 5768186, 'mp3', '/dan-romer/skin/music/09-letting-go-of-the-wheel.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(87, 87, 320, 6014770, 'mp3', '/dan-romer/skin/music/10-at-your-doorstep.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(88, 88, 320, 11950723, 'mp3', '/greg-maroney/the-wedding-chapel/music/greg-maroney-the-wedding-chapel-2019.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(89, 89, 320, 9504921, 'mp3', '/jim-brickman/relax-2/music/01-beautiful.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(90, 90, 320, 11360664, 'mp3', '/jim-brickman/relax-2/music/02-joy-of-life.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(91, 91, 320, 9913494, 'mp3', '/jim-brickman/relax-2/music/03-what-we-believe-in.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(92, 92, 320, 9961542, 'mp3', '/jim-brickman/relax-2/music/04-your-love.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(93, 93, 320, 9448513, 'mp3', '/jim-brickman/relax-2/music/05-that-silent-night.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(94, 94, 320, 2089462, 'mp3', '/jonathan-snipes/trespassers/music/01-machete.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(95, 95, 320, 8130005, 'mp3', '/jonathan-snipes/trespassers/music/02-welcome-to-mojave.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(96, 96, 320, 4609736, 'mp3', '/jonathan-snipes/trespassers/music/03-noon-check-in.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(97, 97, 320, 5531380, 'mp3', '/jonathan-snipes/trespassers/music/04-lets-see-who-it-is.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(98, 98, 320, 6342183, 'mp3', '/jonathan-snipes/trespassers/music/05-doomsday-express.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(99, 99, 320, 4348530, 'mp3', '/jonathan-snipes/trespassers/music/06-beautiful-arent-they.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(100, 100, 320, 9402705, 'mp3', '/jonathan-snipes/trespassers/music/07-decanter.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(101, 101, 320, 13033735, 'mp3', '/jonathan-snipes/trespassers/music/08-she-had-a-gun.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(102, 102, 320, 5121744, 'mp3', '/jonathan-snipes/trespassers/music/09-were-gonna-leave.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(103, 103, 320, 7873991, 'mp3', '/jonathan-snipes/trespassers/music/10-to-escape.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(104, 104, 320, 8411095, 'mp3', '/jonathan-snipes/trespassers/music/11-victor.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(105, 105, 320, 4415421, 'mp3', '/jonathan-snipes/trespassers/music/12-run-the-plates.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(106, 106, 320, 12368127, 'mp3', '/jonathan-snipes/trespassers/music/13-put-the-f-king-gun-down.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(107, 107, 320, 6199046, 'mp3', '/jonathan-snipes/trespassers/music/14-hiding.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(108, 108, 320, 15225901, 'mp3', '/jonathan-snipes/trespassers/music/15-make-it-count.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(109, 109, 320, 3774863, 'mp3', '/jonathan-snipes/trespassers/music/16-sgt-daniels.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(110, 110, 320, 4053838, 'mp3', '/jonathan-snipes/trespassers/music/17-escape.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(111, 111, 320, 12359776, 'mp3', '/jonathan-snipes/trespassers/music/18-you-cant-stop-whats-coming.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(112, 112, 320, 5046432, 'mp3', '/jorge-mendez/somber/music/jorge-mendez-somber-2019.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(113, 113, 320, 6886958, 'mp3', '/kristin-amarie/campane-a-sera/music/kristin-amarie-campane-a-sera-2019.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(114, 114, 320, 14770747, 'mp3', '/ludovico-einaudi/seven-days-walking-day-7/music/01-campfire-var-1-day-7.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(115, 115, 320, 13140755, 'mp3', '/ludovico-einaudi/seven-days-walking-day-7/music/02-ascent-day-7.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(116, 116, 320, 8291821, 'mp3', '/ludovico-einaudi/seven-days-walking-day-7/music/03-a-sense-of-symmetry-day-7.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(117, 117, 320, 7493095, 'mp3', '/ludovico-einaudi/seven-days-walking-day-7/music/04-cold-wind-var-1-day-7.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(118, 118, 320, 4830073, 'mp3', '/ludovico-einaudi/seven-days-walking-day-7/music/05-golden-butterflies-var-1-day-7.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(119, 119, 320, 13599637, 'mp3', '/ludovico-einaudi/seven-days-walking-day-7/music/06-gravity-day-7.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(120, 120, 320, 5447333, 'mp3', '/ludovico-einaudi/seven-days-walking-day-7/music/07-low-mist-var-1-day-7.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(121, 121, 320, 13228119, 'mp3', '/ludovico-einaudi/seven-days-walking-day-7/music/08-low-mist-day-7.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(122, 122, 320, 11883159, 'mp3', '/ludovico-einaudi/seven-days-walking-day-7/music/09-birdsong-day-7.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(123, 123, 320, 6966057, 'mp3', '/ludovico-einaudi/seven-days-walking-day-7/music/10-cold-wind-var-2-day-7.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(124, 124, 320, 14399335, 'mp3', '/ludovico-einaudi/seven-days-walking-day-7/music/11-low-mist-var-2-day-7.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(125, 125, 320, 8812135, 'mp3', '/ludovico-einaudi/seven-days-walking-day-7/music/12-campfire-var-2-day-7.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(126, 126, 320, 7036311, 'mp3', '/movediz/as-one/music/01-sillouette.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(127, 127, 320, 6415639, 'mp3', '/movediz/as-one/music/02-all-right.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(128, 128, 320, 6347727, 'mp3', '/movediz/as-one/music/03-take-me-home.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(129, 129, 320, 4922472, 'mp3', '/movediz/as-one/music/04-grace.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(130, 130, 320, 6464742, 'mp3', '/movediz/as-one/music/05-reach.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(131, 131, 320, 6685217, 'mp3', '/movediz/as-one/music/06-beyond.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(132, 132, 320, 5428211, 'mp3', '/movediz/as-one/music/07-moving-on.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(133, 133, 320, 6027988, 'mp3', '/movediz/as-one/music/08-new-horizons.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(134, 134, 320, 5102199, 'mp3', '/movediz/as-one/music/09-new-way.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(135, 135, 320, 5518082, 'mp3', '/movediz/as-one/music/10-summer-lights.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(136, 136, 320, 4485537, 'mp3', '/nils-frahm/encores-3-ep/music/01-artificially-intelligent.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(137, 137, 320, 28448067, 'mp3', '/nils-frahm/encores-3-ep/music/02-all-armed.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(138, 138, 320, 34008387, 'mp3', '/nils-frahm/encores-3-ep/music/03-amirador.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(139, 139, 320, 7435441, 'mp3', '/piano-peace/simply-piano/music/01-morning-piano.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(140, 140, 320, 10085302, 'mp3', '/piano-peace/simply-piano/music/02-memory-of-you.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(141, 141, 320, 6035271, 'mp3', '/piano-peace/simply-piano/music/03-simplicity.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(142, 142, 320, 8005955, 'mp3', '/piano-peace/simply-piano/music/04-far-from-home.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(143, 143, 320, 8912926, 'mp3', '/piano-peace/simply-piano/music/05-goodbye-music.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(144, 144, 320, 7331998, 'mp3', '/piano-peace/simply-piano/music/06-sleepy-meadows.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(145, 145, 320, 9023679, 'mp3', '/piano-peace/simply-piano/music/07-late-night.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(146, 146, 320, 7582767, 'mp3', '/piano-peace/simply-piano/music/08-easy-living.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(147, 147, 320, 6765655, 'mp3', '/piano-peace/simply-piano/music/09-soft-study.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(148, 148, 320, 7481404, 'mp3', '/piano-peace/simply-piano/music/10-saigon.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(149, 149, 320, 6985094, 'mp3', '/piano-peace/simply-piano/music/11-merry-go-round.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(150, 150, 320, 5608957, 'mp3', '/piano-peace/simply-piano/music/12-piano-polka.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(151, 151, 320, 8268240, 'mp3', '/piano-peace/simply-piano/music/13-a-time-like-no-other.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(152, 152, 320, 5866000, 'mp3', '/piano-peace/simply-piano/music/14-the-upside.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(153, 153, 320, 8226422, 'mp3', '/piano-peace/simply-piano/music/15-the-score.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(154, 154, 320, 7030020, 'mp3', '/piano-peace/simply-piano/music/16-meditation-2.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(155, 155, 320, 10035371, 'mp3', '/reuel/transformation/music/01-broken.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(156, 156, 320, 9157669, 'mp3', '/reuel/transformation/music/02-electric-sky.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(157, 157, 320, 9875514, 'mp3', '/reuel/transformation/music/03-regal-havana.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(158, 158, 320, 8075182, 'mp3', '/reuel/transformation/music/04-earth-addictions.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(159, 159, 320, 9724008, 'mp3', '/reuel/transformation/music/05-transformation.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(160, 160, 320, 11899493, 'mp3', '/reuel/transformation/music/06-night-of-the-witch.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(161, 161, 320, 9156620, 'mp3', '/reuel/transformation/music/07-clockmaker.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(162, 162, 320, 8773140, 'mp3', '/reuel/transformation/music/08-polarized.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(163, 163, 320, 8738657, 'mp3', '/reuel/transformation/music/09-you-and-me.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(164, 164, 320, 13481040, 'mp3', '/salvador-candel/life-is-beautiful/music/01-only-love-is-what-i-feel.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(165, 165, 320, 11721410, 'mp3', '/salvador-candel/life-is-beautiful/music/02-your-goodness.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(166, 166, 320, 11422577, 'mp3', '/salvador-candel/life-is-beautiful/music/03-life-is-beautiful.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(167, 167, 320, 12804951, 'mp3', '/salvador-candel/life-is-beautiful/music/04-wake.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(168, 168, 320, 11365102, 'mp3', '/salvador-candel/life-is-beautiful/music/05-when-i-hug-you.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(169, 169, 320, 7440451, 'mp3', '/salvador-candel/life-is-beautiful/music/06-oh-love.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(170, 170, 320, 10254371, 'mp3', '/salvador-candel/life-is-beautiful/music/07-accompany-me.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(171, 171, 320, 16658555, 'mp3', '/salvador-candel/life-is-beautiful/music/08-sunset-eschoes.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(172, 172, 320, 13752698, 'mp3', '/salvador-candel/life-is-beautiful/music/09-greeting-the-sun.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(173, 173, 320, 11144622, 'mp3', '/salvador-candel/life-is-beautiful/music/10-in-a-dream.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(174, 174, 320, 10343192, 'mp3', '/salvador-candel/life-is-beautiful/music/11-holding-hands.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(175, 175, 320, 11514512, 'mp3', '/salvador-candel/life-is-beautiful/music/12-floating.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(176, 176, 320, 6943974, 'mp3', '/simply-three/bad-guy/music/simply-three-bad-guy-2019.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(177, 177, 320, 6863469, 'mp3', '/simply-three/sucker/music/simply-three-sucker-2019.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(178, 178, 320, 4708471, 'mp3', '/sonic-symphony/stories-and-diaries/music/01-pura-vida.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(179, 179, 320, 6657228, 'mp3', '/sonic-symphony/stories-and-diaries/music/02-a-pixelated-universe.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(180, 180, 320, 5570528, 'mp3', '/sonic-symphony/stories-and-diaries/music/03-mosaic-like-codes.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(181, 181, 320, 5711616, 'mp3', '/sonic-symphony/stories-and-diaries/music/04-self-forming-awareness.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(182, 182, 320, 4930001, 'mp3', '/sonic-symphony/stories-and-diaries/music/05-hacking-reality.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(183, 183, 320, 5202726, 'mp3', '/sonic-symphony/stories-and-diaries/music/06-in-a-planck-minute.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(184, 184, 320, 5661428, 'mp3', '/sonic-symphony/stories-and-diaries/music/07-e8-8d-crystals.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(185, 185, 320, 5271706, 'mp3', '/sonic-symphony/stories-and-diaries/music/08-terraforming-mars.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(186, 186, 320, 5228854, 'mp3', '/sonic-symphony/stories-and-diaries/music/09-endless-feedback-loop.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(187, 187, 320, 5415916, 'mp3', '/sonic-symphony/stories-and-diaries/music/10-wonders-of-the-universe.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(188, 188, 320, 22242452, 'mp3', '/tatsuya-koumazaki-and-febian-reza-pane/forest-suite/music/01-the-sky-and-the-children.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(189, 189, 320, 3764481, 'mp3', '/tatsuya-koumazaki-and-febian-reza-pane/forest-suite/music/02-invitation-to-fairy-forest.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(190, 190, 320, 22896546, 'mp3', '/tatsuya-koumazaki-and-febian-reza-pane/forest-suite/music/03-forest-in-february.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(191, 191, 320, 13198858, 'mp3', '/tatsuya-koumazaki-and-febian-reza-pane/forest-suite/music/04-breathing-in-the-forest.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(192, 192, 320, 22826552, 'mp3', '/tatsuya-koumazaki-and-febian-reza-pane/forest-suite/music/05-a-promise-with-the-forest.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(193, 193, 320, 15554085, 'mp3', '/tatsuya-koumazaki-and-febian-reza-pane/forest-suite/music/06-emptiness-juvenile-tian-yu-wu-lin-harp.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(194, 194, 320, 17598928, 'mp3', '/tatsuya-koumazaki-and-febian-reza-pane/forest-suite/music/07-kuroyuri-in-the-afternoon.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(195, 195, 320, 15231189, 'mp3', '/tatsuya-koumazaki-and-febian-reza-pane/forest-suite/music/08-sunshine-among-the-leaves.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(196, 196, 320, 25276835, 'mp3', '/tatsuya-koumazaki-and-febian-reza-pane/forest-suite/music/09-moonlit-night-at-the-flowery-river-in-spring-fang-jinlong-pipa.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(197, 197, 320, 10095517, 'mp3', '/tatsuya-koumazaki-and-febian-reza-pane/forest-suite/music/10-between-the-heaven-and-earth.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(198, 198, 320, 10533334, 'mp3', '/tatsuya-koumazaki-and-febian-reza-pane/forest-suite/music/11-walking-in-the-lonely-forest.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(199, 199, 320, 12817455, 'mp3', '/tatsuya-koumazaki-and-febian-reza-pane/forest-suite/music/12-my-warming-home.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(200, 200, 320, 10464328, 'mp3', '/tatsuya-koumazaki-and-febian-reza-pane/forest-suite/music/13-gavotte-flute.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(201, 201, 320, 4320005, 'mp3', '/trevor-gureckis/bloodline/music/01-go-back-to-sleep.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(202, 202, 320, 3828881, 'mp3', '/trevor-gureckis/bloodline/music/02-birth.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(203, 203, 320, 2989840, 'mp3', '/trevor-gureckis/bloodline/music/03-can-i-help.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(204, 204, 320, 4393148, 'mp3', '/trevor-gureckis/bloodline/music/04-what-he-deserves.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(205, 205, 320, 5343981, 'mp3', '/trevor-gureckis/bloodline/music/05-hate.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(206, 206, 320, 2350383, 'mp3', '/trevor-gureckis/bloodline/music/06-thank-you-for-sharing.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(207, 207, 320, 4683606, 'mp3', '/trevor-gureckis/bloodline/music/07-hush.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(208, 208, 320, 5292789, 'mp3', '/trevor-gureckis/bloodline/music/08-not-easy.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(209, 209, 320, 2659666, 'mp3', '/trevor-gureckis/bloodline/music/09-i-saw-what-you-did.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(210, 210, 320, 6538310, 'mp3', '/trevor-gureckis/bloodline/music/10-good-boy.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(211, 211, 320, 2600095, 'mp3', '/trevor-gureckis/bloodline/music/11-i-hated-him.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(212, 212, 320, 3392138, 'mp3', '/trevor-gureckis/bloodline/music/12-like-a-son-to-me.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(213, 213, 320, 8435862, 'mp3', '/trevor-gureckis/bloodline/music/13-whatever-it-takes.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(214, 214, 320, 4068197, 'mp3', '/trevor-gureckis/bloodline/music/14-she-needs-this-family.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(215, 215, 320, 5788093, 'mp3', '/trevor-gureckis/bloodline/music/15-what-about-the-boy.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(216, 216, 320, 2386948, 'mp3', '/trevor-gureckis/bloodline/music/16-planting-evidence.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(217, 217, 320, 8954116, 'mp3', '/trevor-gureckis/bloodline/music/17-bloodline.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(218, 218, 320, 16022192, 'mp3', '/various-artists/best-of-deep-house-2019-vol-03/music/01-pale-blue.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(219, 219, 320, 12101735, 'mp3', '/various-artists/best-of-deep-house-2019-vol-03/music/02-timeless.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(220, 220, 320, 13701550, 'mp3', '/various-artists/best-of-deep-house-2019-vol-03/music/03-boundless-extended-mix.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(221, 221, 320, 16722292, 'mp3', '/various-artists/best-of-deep-house-2019-vol-03/music/04-allure.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(222, 222, 320, 12957498, 'mp3', '/various-artists/best-of-deep-house-2019-vol-03/music/05-tides.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(223, 223, 320, 17024255, 'mp3', '/various-artists/best-of-deep-house-2019-vol-03/music/06-face-to-face.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(224, 224, 320, 16882163, 'mp3', '/various-artists/best-of-deep-house-2019-vol-03/music/07-silver-london.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(225, 225, 320, 13467415, 'mp3', '/various-artists/best-of-deep-house-2019-vol-03/music/08-gloom.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(226, 226, 320, 17101620, 'mp3', '/various-artists/best-of-deep-house-2019-vol-03/music/09-a-thorn-amongst-roses.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(227, 227, 320, 13906286, 'mp3', '/various-artists/best-of-deep-house-2019-vol-03/music/10-limbo-deep-mix.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(228, 228, 320, 10861469, 'mp3', '/various-artists/best-of-deep-house-2019-vol-03/music/11-equilibrium-law.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(229, 229, 320, 13821643, 'mp3', '/various-artists/best-of-deep-house-2019-vol-03/music/12-open-road.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(230, 230, 320, 16422416, 'mp3', '/various-artists/best-of-deep-house-2019-vol-03/music/13-prana.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(231, 231, 320, 15661700, 'mp3', '/various-artists/best-of-deep-house-2019-vol-03/music/14-voyager.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(232, 232, 320, 13141422, 'mp3', '/various-artists/best-of-deep-house-2019-vol-03/music/15-clazamas.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(233, 233, 320, 13141462, 'mp3', '/various-artists/best-of-deep-house-2019-vol-03/music/16-make-a-wish-jay-fm-remix.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(234, 234, 320, 16072350, 'mp3', '/various-artists/yoga-downtempo/music/01-sol.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(235, 235, 320, 18294831, 'mp3', '/various-artists/yoga-downtempo/music/02-ticon.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(236, 236, 320, 17615685, 'mp3', '/various-artists/yoga-downtempo/music/03-twilight-acid-pauli-remix.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(237, 237, 320, 23310374, 'mp3', '/various-artists/yoga-downtempo/music/04-factor-30.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(238, 238, 320, 16389978, 'mp3', '/various-artists/yoga-downtempo/music/05-niv-original-mix.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(239, 239, 320, 13699409, 'mp3', '/various-artists/yoga-downtempo/music/06-wind-of-freedom-original-mix.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(240, 240, 320, 15766226, 'mp3', '/various-artists/yoga-downtempo/music/07-precious-story.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(241, 241, 320, 15262590, 'mp3', '/various-artists/yoga-downtempo/music/08-napauken-jpattersson-remix.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(242, 242, 320, 14678528, 'mp3', '/various-artists/yoga-downtempo/music/09-smek-rey-and-kjavik-remix.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(243, 243, 320, 16603175, 'mp3', '/various-artists/yoga-downtempo/music/10-wanderlust-aiwaa-remix.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(244, 244, 320, 19517396, 'mp3', '/various-artists/yoga-downtempo/music/11-syria-satori-remix.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(245, 245, 320, 18968772, 'mp3', '/various-artists/yoga-downtempo/music/12-satya.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(246, 246, 320, 18797484, 'mp3', '/various-artists/yoga-downtempo/music/13-as-time-goes-by-original-mix.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(247, 247, 320, 18177875, 'mp3', '/various-artists/yoga-downtempo/music/14-tankwa-town.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(248, 248, 320, 20173597, 'mp3', '/various-artists/yoga-downtempo/music/15-oriental-tales-original-mix.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(249, 249, 320, 16292839, 'mp3', '/various-artists/yoga-downtempo/music/16-mount-kaskar-original-mix.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49'),
(250, 250, 320, 19828779, 'mp3', '/various-artists/yoga-downtempo/music/17-breakfast-in-the-hut.mp3', '2020-11-11 05:23:49', '2020-11-11 05:23:49');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `music_sources`
--
ALTER TABLE `music_sources`
  ADD PRIMARY KEY (`id`),
  ADD KEY `music_sources_music_id_foreign` (`music_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `music_sources`
--
ALTER TABLE `music_sources`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=251;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `music_sources`
--
ALTER TABLE `music_sources`
  ADD CONSTRAINT `music_sources_music_id_foreign` FOREIGN KEY (`music_id`) REFERENCES `musics` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
