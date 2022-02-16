-- phpMyAdmin SQL Dump
-- version 4.8.3
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Фев 16 2022 г., 20:03
-- Версия сервера: 5.6.41
-- Версия PHP: 5.5.38

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `store`
--

-- --------------------------------------------------------

--
-- Структура таблицы `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `status` int(1) NOT NULL DEFAULT '1',
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `date_add` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `cart`
--

INSERT INTO `cart` (`id`, `status`, `user_id`, `product_id`, `date_add`) VALUES
(18, 1, 1, 6, '2022-01-28 20:13:06'),
(19, 1, 1, 9, '2022-01-28 20:13:07'),
(24, 1, 1, 4, '2022-01-28 20:28:40'),
(25, 1, 1, 4, '2022-01-28 20:28:44'),
(27, 1, 1, 11, '2022-01-28 20:29:38'),
(28, 1, 1, 8, '2022-01-28 20:29:44'),
(29, 1, 1, 1, '2022-01-28 20:31:20'),
(30, 1, 1, 15, '2022-01-29 11:04:43'),
(31, 1, 3, 1, '2022-01-29 21:29:24'),
(32, 1, 3, 3, '2022-01-29 21:29:52'),
(33, 1, 1, 6, '2022-02-08 19:46:42'),
(34, 1, 1, 9, '2022-02-11 17:43:22');

-- --------------------------------------------------------

--
-- Структура таблицы `employee`
--

CREATE TABLE `employee` (
  `id` int(11) NOT NULL,
  `status` int(1) NOT NULL DEFAULT '0',
  `name` text NOT NULL,
  `surname` text NOT NULL,
  `phone` int(11) NOT NULL,
  `post` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `employee`
--

INSERT INTO `employee` (`id`, `status`, `name`, `surname`, `phone`, `post`) VALUES
(1, 1, 'Данил', 'Струченков', 1, 'Директор');

-- --------------------------------------------------------

--
-- Структура таблицы `method_of_obtaining`
--

CREATE TABLE `method_of_obtaining` (
  `id` int(11) NOT NULL,
  `status` int(1) NOT NULL DEFAULT '0',
  `name` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `method_of_obtaining`
--

INSERT INTO `method_of_obtaining` (`id`, `status`, `name`) VALUES
(1, 1, 'Самовывоз'),
(2, 1, 'Курьерская доставка');

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `status` int(1) NOT NULL DEFAULT '0',
  `user_id` int(11) NOT NULL,
  `datetime_add` datetime NOT NULL,
  `price` float NOT NULL,
  `payment_method` int(11) NOT NULL,
  `method_of_obtaining` int(11) NOT NULL,
  `employee` int(11) NOT NULL,
  `point_of_issue` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `orders`
--

INSERT INTO `orders` (`id`, `status`, `user_id`, `datetime_add`, `price`, `payment_method`, `method_of_obtaining`, `employee`, `point_of_issue`) VALUES
(4, 1, 1, '2022-01-20 19:18:00', 300, 1, 1, 1, 1),
(5, 0, 1, '2022-02-12 13:30:11', 6856, 1, 1, 1, 2);

-- --------------------------------------------------------

--
-- Структура таблицы `order_list_product`
--

CREATE TABLE `order_list_product` (
  `id` int(11) NOT NULL,
  `orders_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `order_list_product`
--

INSERT INTO `order_list_product` (`id`, `orders_id`, `product_id`) VALUES
(1, 4, 1);

-- --------------------------------------------------------

--
-- Структура таблицы `payment_method`
--

CREATE TABLE `payment_method` (
  `id` int(11) NOT NULL,
  `status` int(1) NOT NULL DEFAULT '0',
  `name` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `payment_method`
--

INSERT INTO `payment_method` (`id`, `status`, `name`) VALUES
(1, 1, 'Наличный расчёт'),
(2, 1, 'Банковская карта'),
(3, 1, 'Денежный перевод');

-- --------------------------------------------------------

--
-- Структура таблицы `point_of_issue`
--

CREATE TABLE `point_of_issue` (
  `id` int(11) NOT NULL,
  `status` int(11) NOT NULL,
  `address` text NOT NULL,
  `working_hours` text NOT NULL,
  `phone` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `point_of_issue`
--

INSERT INTO `point_of_issue` (`id`, `status`, `address`, `working_hours`, `phone`) VALUES
(1, 1, 'г. Донецк, ул. Университетская 1', 'Пн - Вс. 10:00 - 20:00', '380713222222'),
(2, 1, 'г. Донецк, ул. 230-Стрелковой дивизии д. 13', 'Пн - Вс. 09:00 - 19:00', '380713222266');

-- --------------------------------------------------------

--
-- Структура таблицы `product`
--

CREATE TABLE `product` (
  `id` int(11) NOT NULL,
  `status` int(1) NOT NULL DEFAULT '0',
  `article` text NOT NULL,
  `name` text NOT NULL,
  `category` int(11) NOT NULL,
  `provider` int(11) NOT NULL,
  `price` float NOT NULL,
  `sale` int(11) NOT NULL,
  `image_promo` text NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `product`
--

INSERT INTO `product` (`id`, `status`, `article`, `name`, `category`, `provider`, `price`, `sale`, `image_promo`, `description`) VALUES
(1, 1, 'НТ41839', 'Процессор Intel Core i9 11900KF', 1, 1, 50990, 5, 'https://steelsmart.shop/images/cms/thumbs/52231f01cb03f1b57c3d335e5d1ff1ba09c2fb1b/484dcd83-d728-11eb-80e0-9dd23f311ac2_228_auto_jpeg_5_90.jpeg?1643206733=', 'Процессор Intel Core i9-11900KF – чип со сбалансированной производительностью. Можно использовать его для создания различных сборок. При изготовлении применялся технологический процесс 14 нм. Он позволяет добиться небольшого потребления энергии и тепловыделения. Процессор выполнен с применением архитектуры Rocket Lake. Она позволила поднять производительность в сравнении с чипами прошлого поколения. Используется восемь ядер и шестнадцать потоков для обработки информации.'),
(2, 1, 'НТ40871', 'Процессор Intel Core i7 11700F', 1, 1, 28990, 0, 'https://steelsmart.shop/images/cms/thumbs/1dee4e4bc0f62265e0895794552086d23b9d3627/609571ea-918d-11eb-80d6-b90f6a055c1a_228_auto_jpg_5_90.jpg?1643206629=', 'Процессор Intel Core i7-11700 – чип со сбалансированной производительностью. Можно использовать его для создания различных сборок. При изготовлении применялся технологический процесс 14 нм. Он позволяет добиться небольшого потребления энергии и тепловыделения. Процессор выполнен с применением архитектуры Rocket Lake. Она позволила поднять производительность в сравнении с чипами прошлого поколения. Используется восемь ядер и шестнадцать потоков для обработки информации.'),
(3, 1, 'НТ38151', 'Процессор Intel Celeron G5905', 1, 1, 5190, 0, 'https://steelsmart.shop/images/cms/data/import_files/07/07804506-2dc9-11eb-80ce-a3575b3d0835.jpeg?1643179185', 'Процессор Intel Celeron G5905 – чип со сбалансированной производительностью. Можно использовать его для создания домашних и офисных сборок. При изготовлении применялся технологический процесс 14 нм. Он позволяет добиться небольшого потребления энергии и тепловыделения. Процессор выполнен с применением архитектуры Comet Lake. Она позволила поднять производительность в сравнении с чипами прошлого поколения. Используется два ядра и два потока для обработки информации.'),
(4, 0, 'НТ45705', 'Процессор Intel Core i5 12400F', 1, 1, 19990, 10, 'https://steelsmart.shop/images/cms/data/import_files/33/336d48d7-7602-11ec-80f4-b260be2bc5ec.jpg?1643179029', 'Процессор Intel Core i5-12400F – чип со сбалансированной производительностью. Можно использовать его для создания различных сборок. При изготовлении применялся технологический процесс 10 нм. Он позволяет добиться небольшого потребления энергии и тепловыделения. Процессор выполнен с применением архитектуры Alder Lake. Она позволила поднять производительность в сравнении с чипами прошлого поколения. Используется шесть ядер и двенадцать потоков для обработки информации.'),
(5, 1, 'НТ43409', 'Процессор AMD Ryzen 3 1200', 1, 1, 7890, 0, 'https://steelsmart.shop/images/cms/data/import_files/24/24f5f9bc-21f8-11ec-80ed-aab54b596d24.jpeg?1643178537', 'Процессор AMD Ryzen 3 1200 OEM, созданный на основе архитектуры Zen, имеет четыре ядра Summit Ridge и четыре канала обработки данных. Он может послужить главным компонентом для сборки мощной домашней станции, уверенно работающей даже с ресурсоемким софтом, или производительной игровой машины. Имея базовую частоту 3100 МГц, эта модель может автоматически разгоняться до 3400 МГц в случае возрастания нагрузки.\r\nПроцессор AMD Ryzen 3 1200 OEM обладает тепловыделением на уровне 65 Вт. Он не потребует особенно мощных и эффективных систем охлаждения: с отводом тепла от этого устройства справится стандартная активная система воздушного охлаждения с процессорным кулером. Процессор может взаимодействовать с ОЗУ типа DDR4 и поддерживает максимальный объем оперативной памяти 32 ГБ.'),
(6, 1, 'НТ29355', 'Процессор AMD Athlon X4 950', 1, 1, 4000, 15, 'https://steelsmart.shop/images/cms/data/import_files/68/6890f0e8-52cd-11e9-8179-00155d05fb01.jpeg?1643208401', 'Процессор AMD Athlon X4 950 OEM, для установки которого нужен сокет AM4, станет отличным выбором для пользователей, привыкших эксплуатировать устройства, подходящие для универсального применения. Возможностей этого процессора достаточно для обеспечения нужного уровня производительности в большинстве игр. Если вы хотите использовать дискретную видеокарту, не занимаясь отключением встроенной в процессор графики, то процессор подходит для этого: интегрированное графическое ядро отсутствует. Отсутствует и комплектная система охлаждения, поэтому вы сможете выбрать ее самостоятельно.\r\nПроцессор AMD Athlon X4 950 OEM характеризуется базовой частотой 3500 МГц. В турборежиме частота может достигать 3800 МГц. Процессор совместим с памятью DDR4. Можно использовать до 64 ГБ памяти, функционирующей с частотой от 1600 до 2400 МГц.'),
(7, 1, 'НТ41512', 'Монитор 27\" MSI Optix G271', 12, 1, 28490, 0, 'https://steelsmart.shop/images/cms/data/import_files/6a/6a42be2d-bb08-11eb-80dd-ef5505ab7481.jpeg?1643188169', 'Надежный монитор игровой MSI Optix G271 с IPS экраном диагональю 27\" с разрешением 1920х1080 и частотой обновления 144 Гц - отличный подарок настоящим геймерам, которые ценят высокое качество изображения в яркой цветовой гамме, скорость и плавность игрового процесса в динамичных играх без задержек, рывков и зависаний. Время отклика составляет 1 мс.\r\nДля подключения к монитору игровому MSI Optix G271 различных устройств предусмотрены интерфейсы Display Port и HDMI. Углы обзора у него 178° по горизонтали и вертикали. Матовое покрытие корпуса предохраняет от следов от пальцев. Прочная подставка позволяет регулировать угол наклона в диапазоне от -5° до +20°. Имеется разъем для подключения наушников 3.5 мм. Устройство можно монтировать на стене креплением VESA 100х100, что актуально в небольших по площади помещениях. Блок питания здесь внешний, энергопотребление равно 27 Вт.'),
(8, 1, 'НТ42413', 'Монитор 27\" Xiaomi Redmi Display', 12, 1, 16990, 0, 'https://steelsmart.shop/images/cms/data/import_files/c9/c9e96566-f391-11eb-80e3-ef4e4cd9f3f3.jpeg?1643178828', 'Ощутите полную безграничность\r\nТонкие рамки для полного погружения\r\nМонитор обладает сверхтонкими рамками с трёх сторон, что создает ощущение полной безграничности и погружения'),
(9, 1, 'НТ43249', 'Монитор 27\" Philips 272E1GAEZ', 12, 1, 27800, 15, 'https://steelsmart.shop/images/cms/data/import_files/9b/9b7ce5f5-1bb2-11ec-80ec-f44db4bb9367.jpeg?1643203069', 'Игровой монитор Philips E line-это отличный универсальный дисплей, который обеспечивает серьезный игровой процесс без разрывов. AMD FreeSync , быстрая частота обновления 144 Гц и 1 мс обеспечивают плавное развлечение независимо от того, играете ли вы в игры или смотрите фильмы.'),
(10, 1, 'НТ43260', 'Монитор 27\" AOC 27G2U', 12, 1, 25490, 0, 'https://steelsmart.shop/images/cms/data/import_files/d2/d27e1e0e-1c43-11ec-80ec-f44db4bb9367.jpeg?1643179724', 'Азартные геймеры по достоинству оценят этот 27-дюймовый IPS-дисплей с точной цветопередачей с плавной частотой обновления 144 Гц, временем отклика MPRT 1 мс и поддержкой FreeSync Premium. Игровой монитор обеспечен безрамной конструкцией с красными акцентами.Время отклика равное 1 мс означает скорость без размытия изображения для полноценного наслаждения игрой. Скоростное движения и драматичные переходы будут плавными без раздражающих задержек изображения. Выберите правильный путь к успеху, не позволяйте медленному монитору остановить вас.У большинства современных мониторов частота обновления экрана составляет 60 Гц – и этого может быть вполне достаточно для среднестатистического геймера. Но поклонникам игр с быстрым движением (например – гонок) нужно быть готовыми к значительному размытию картинки на мониторе с такой частотой. Установите в два раза большую частоту кадров, чем другие мониторы, и распрощайтесь с заиканием изображения и размытым движением. Благодаря частоте обновления 144 Гц каждый кадр отображается четко и плавно, поэтому вы можете точно выстроить кадры и оценить скоростные гонки во всей их красе. Сверхбыстрая частота обновления 144 Гц делает игровую реальность максимально динамичной, живой и насыщенной. Оцените сверхскоростные гонки во всей их красе! Используйте графический вывод вашего ПК с монитором, который может с этим справиться: 144 Гц переводит высокую частоту кадров в уровень плавности и скорости отклика, подходящий для профессиональных игроков и самых опытных. В играх, которые не отличаются высокой интенсивностью изменений игровой реальности, но при этом требуют быстрых и четких действий игрока (таких, как Dota 2), частота обновления 144 Гц обеспечивает сокращение задержек между движениями мыши и перемещением курсора на экране. Игрок получает полный контроль над игровым процессом!'),
(11, 1, 'НТ45437', 'Монитор 34\" Huawei MateView GT', 12, 1, 40890, 3, 'https://steelsmart.shop/images/cms/data/import_files/50/50dcf9de-7376-11ec-80f4-b260be2bc5ec.jpg?1643178903', 'HUAWEI MateView GT получил большой 34-дюймовый изогнутый дисплей с радиусом кривизны 1500 мм и максимальной яркостью 350 кд/м2. Дисплей имеет разрешение 3440 х 1440 пикселей, соотношение сторон 21 : 9 и контрастность 4000 : 1. Он поддерживает максимальную частоту обновления 165 Гц.'),
(12, 1, 'НТ43349', 'Видеокарта AMD Radeon RX 6700 XT', 6, 1, 98990, 0, 'https://steelsmart.shop/images/cms/data/import_files/e4/e498322c-1e9d-11ec-80ed-aab54b596d24.jpeg?1643191185', 'Видеокарта ASUS Dual Radeon RX 6700 XT на базе архитектуры AMD RDNA 2, оснащенная 40 мощными улучшенными вычислительными блоками, кэш-памятью AMD Infinity Cache и выделенной памятью GDDR6 объемом 12 ГБ, обеспечивает сверхвысокую частоту кадров и великолепные ощущения при игре с разрешением 1440p.'),
(13, 1, 'НТ29375', 'Видеокарта nVidia RTX 2070 MSI RTX 2070 GAMING 8G', 6, 1, 48090, 0, 'https://steelsmart.shop/images/cms/data/import_files/2f/2fdd7e6d-55fb-11e9-817c-00155d05fb01.jpeg?1643210736', 'Культовая серия видеокарт Gaming с двухвентиляторным кулером возвращается! Черный цвет сочетается в их облике с серым цветом оружейного металла, и на этом фоне ярко выделяется полноцветная подсветка. На обратной стороне устройства имеется металлическая усилительная пластина со шлифованной поверхностью. Видеокарты MSI Gaming – созданы, чтобы удивлять вас!\r\nМощная система охлаждения Twin Frozr 7-го поколения с инновационными вентиляторами Torx 3.0 гарантирует стабильную и тихую работу видеокарты благодаря низкой температуре.\r\nПрилагаемое к видеокарте MSI программное обеспечение поможет выжать из нее максимум скорости и персонализировать ее параметры по своему вкусу.'),
(14, 1, 'НТ45661', 'Видеокарта nVidia RTX 3060Ti Asus DUAL-RTX3060TI-8G-MINI-V2', 6, 1, 94990, 0, 'https://steelsmart.shop/images/cms/data/import_files/b7/b7f1f5d9-75d4-11ec-80f4-b260be2bc5ec.jpg?1643179500', 'Видеокарта ASUS DUAL GeForce RTX 3060 Ti MINI OC Edition V2 (LHR) создана на базе архитектуры NVIDIA Ampere и обеспечивает геймерам превосходную производительность и доступ к технологиям искусственного интеллекта и трассировки лучей в реальном времени. Вооружитесь видеокартами RTX.'),
(15, 1, 'НТ24506', 'Видеокарта nVidia GTX 1060 Gigabyte GV-N1060IXOC-6GD', 6, 1, 18490, 5, 'https://steelsmart.shop/images/cms/data/import_files/20/209ffe3e-faa4-11e7-8141-00155d05fb01.jpeg?1643185790', 'Видеокарта GIGABYTE GeForce GTX 1060 MINI OC [GV-N1060IXOC-6GD] подключается к интерфейсу PCI-E версии 3.0 на материнской плате ПК и предлагает сразу 6 ГБ видеопамяти для уверенной обработки ресурсозатратного графического контента. Она позволит запускать не только требовательные к \"железу\" современные видеоигры, но и будущие хиты игрового мира. Благодаря своей технологичности, сочетающейся с привлекательной ценой, эта модель заслужила признание геймеров.\r\nРаботающая в напряженной тепловом режиме видеокарта GIGABYTE GeForce GTX 1060 MINI OC [GV-N1060IXOC-6GD] охлаждается посредством одного осевого вентилятора и системы медных композитных трубок. Она оснащена видеовыходами HDMI, DisplayPort, 2 х DVI-D для присоединения мониторов и поддерживает взаимодействие с четырьмя устройствами вывода графики одновременно. Обладая высоким потенциалом, видеопроцессор приятно удивляет малым расходом электроэнергии, не превышающим 120 Вт в час.'),
(16, 1, 'НТ42210', 'Видеокарта nVidia GTX 1050Ti MSI GTX 1050 Ti 4G OCV1', 6, 1, 23990, 0, 'https://steelsmart.shop/images/cms/data/import_files/29/29338879-e94b-11eb-80e3-ef4e4cd9f3f3.jpeg?1643210732', 'Видеокарта MSI GeForce GTX 1050 Ti OCV1 [GTX 1050 Ti 4G OCV1] сочетает в себе высокий уровень технических характеристик и исключительную компактность. Длина видеоадаптера равна лишь 177 мм. Вs сможете смонтировать устройство в крайне компактном корпусе. При монтаже необходимо обеспечить наличие двух свободных слотов расширения.\r\nВидеокарта MSI GeForce GTX 1050 Ti OCV1 [GTX 1050 Ti 4G OCV1] имеет уровень производительности, достаточный для эффективной работы в составе игровых системных блоков среднего уровня. Такие компьютеры способны удовлетворить потребности большинства любителей видеоигр. Модель работает на базе графического процессора GeForce GTX 1050 Ti, штатная частота которого составляет 1341 МГц. Раскрыть потенциал видеокарты помогают 4 ГБ памяти GDDR5, пропускная способность которой равна 112 ГБ/с.\r\nКонструкцией видеоадаптера предусмотрена возможность одновременного подключения 3 мониторов. Помимо компактности, важной особенностью модели является крайне невысокий уровень энергопотребления: максимальная величина этого показателя равна лишь 75 Вт.');

-- --------------------------------------------------------

--
-- Структура таблицы `product_category`
--

CREATE TABLE `product_category` (
  `id` int(11) NOT NULL,
  `status` int(1) NOT NULL DEFAULT '0',
  `name` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `product_category`
--

INSERT INTO `product_category` (`id`, `status`, `name`) VALUES
(1, 1, 'Процессоры'),
(2, 1, 'Системы охлаждения'),
(3, 1, 'Материнские платы'),
(4, 1, 'Оперативная память'),
(5, 1, 'Жесткие диски и аксессуары'),
(6, 1, 'Видеокарты'),
(7, 1, 'Приводы оптические'),
(8, 1, 'Блоки питания'),
(9, 1, 'Корпуса'),
(10, 1, 'Доп. комплектующие'),
(11, 1, 'Компьютеры'),
(12, 1, 'Мониторы'),
(13, 1, 'Ноутбуки'),
(14, 1, 'Аудио-периферия'),
(15, 1, 'Принтеры и МФУ');

-- --------------------------------------------------------

--
-- Структура таблицы `product_comments`
--

CREATE TABLE `product_comments` (
  `id` int(11) NOT NULL,
  `status` int(1) NOT NULL DEFAULT '1',
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `datetime_add` datetime NOT NULL,
  `comment` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `product_comments`
--

INSERT INTO `product_comments` (`id`, `status`, `user_id`, `product_id`, `datetime_add`, `comment`) VALUES
(1, 1, 1, 1, '2022-01-20 19:18:00', 'Отличный процессор'),
(2, 1, 1, 1, '2022-01-27 09:28:15', 'Отличный товар'),
(3, 1, 1, 1, '2022-01-12 05:24:00', 'Очень рад товару');

-- --------------------------------------------------------

--
-- Структура таблицы `product_evaluation`
--

CREATE TABLE `product_evaluation` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `evaluation` int(1) NOT NULL DEFAULT '3' COMMENT '1-5'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `product_evaluation`
--

INSERT INTO `product_evaluation` (`id`, `product_id`, `user_id`, `evaluation`) VALUES
(1, 1, 1, 5),
(3, 1, 1, 3),
(4, 1, 1, 5),
(6, 1, 1, 3);

-- --------------------------------------------------------

--
-- Структура таблицы `product_features`
--

CREATE TABLE `product_features` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `specifications` int(11) NOT NULL,
  `content` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `product_features`
--

INSERT INTO `product_features` (`id`, `product_id`, `specifications`, `content`) VALUES
(1, 1, 3, '95 W'),
(2, 1, 2, 'Intel'),
(3, 1, 1, '3.8 - 4.2'),
(4, 1, 6, 'L3 16 Мб'),
(5, 2, 7, 's1200'),
(6, 2, 3, '65 W'),
(7, 2, 1, '8x2.5-4.9 ГГц'),
(8, 2, 2, 'Intel'),
(9, 2, 6, 'L3 16 Мб'),
(10, 2, 7, 's1200'),
(11, 3, 3, '58 W'),
(12, 3, 1, '2x3.5 ГГц'),
(13, 3, 2, 'Intel'),
(14, 3, 6, 'L2 4 Мб'),
(15, 3, 7, 's1200'),
(16, 4, 3, '117 W'),
(17, 4, 1, '6x2.5-4.4 ГГц'),
(18, 4, 2, 'Intel'),
(19, 4, 6, 'L3 18 Мб'),
(20, 4, 7, 's1700'),
(21, 5, 3, '56 W'),
(22, 5, 1, '4x3.4 ГГц'),
(23, 5, 2, 'AMD'),
(24, 5, 6, 'L3 10 Мб'),
(25, 5, 7, 'AM4'),
(26, 6, 3, '65 W'),
(27, 6, 1, '4x3.5 ГГц'),
(28, 6, 2, 'AMD'),
(29, 6, 6, 'L2 2 Мб'),
(30, 6, 7, 'AM4'),
(31, 1, 1, '8x3.5-5.3 ГГц'),
(32, 1, 7, 's1200');

-- --------------------------------------------------------

--
-- Структура таблицы `product_specifications`
--

CREATE TABLE `product_specifications` (
  `id` int(11) NOT NULL,
  `status` int(1) NOT NULL DEFAULT '1',
  `name` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `product_specifications`
--

INSERT INTO `product_specifications` (`id`, `status`, `name`) VALUES
(1, 1, 'Частота'),
(2, 1, 'Процессор'),
(3, 1, 'Потребляема мощность'),
(4, 1, 'Объем видеопамяти'),
(5, 1, 'Тип Памяти'),
(6, 1, 'Кэш'),
(7, 1, 'Сокет');

-- --------------------------------------------------------

--
-- Структура таблицы `provider`
--

CREATE TABLE `provider` (
  `id` int(11) NOT NULL,
  `status` int(1) NOT NULL DEFAULT '0',
  `name` text NOT NULL,
  `phone` int(11) NOT NULL,
  `email` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `provider`
--

INSERT INTO `provider` (`id`, `status`, `name`, `phone`, `email`) VALUES
(1, 1, 'Steelsmart', 0, 'info@steelsmart.shop');

-- --------------------------------------------------------

--
-- Структура таблицы `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `status` int(1) NOT NULL DEFAULT '1',
  `category` int(11) NOT NULL,
  `username` text NOT NULL,
  `password` text NOT NULL,
  `name` text NOT NULL,
  `surname` text NOT NULL,
  `email` text NOT NULL,
  `birthday` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `user`
--

INSERT INTO `user` (`id`, `status`, `category`, `username`, `password`, `name`, `surname`, `email`, `birthday`) VALUES
(1, 1, 1, 'aleksandr_linnik', 'admin', 'Александр', 'Федотов', 'aleksandr.linnik.00@gmail.com', '2000-01-08'),
(2, 1, 1, 'puppy_boy', 'puppy_boy', 'Роман', 'Шеремет', 'rome45976@gmail.com', '1999-03-28'),
(3, 1, 1, 'bond', 'bond', 'Виктория', 'ПидалЬевна', '', '1995-09-08'),
(4, 1, 1, 'mdiv', 'mdiv', 'Михаил', 'Сергиенко', '', '2001-01-25');

-- --------------------------------------------------------

--
-- Структура таблицы `user_category`
--

CREATE TABLE `user_category` (
  `id` int(11) NOT NULL,
  `status` int(1) NOT NULL DEFAULT '0',
  `name` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `user_category`
--

INSERT INTO `user_category` (`id`, `status`, `name`) VALUES
(1, 1, 'Покупатель');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `employee`
--
ALTER TABLE `employee`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `method_of_obtaining`
--
ALTER TABLE `method_of_obtaining`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_ibfk_1` (`employee`),
  ADD KEY `payment_method` (`payment_method`),
  ADD KEY `method_of_obtaining` (`method_of_obtaining`),
  ADD KEY `point_of_issue` (`point_of_issue`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `order_list_product`
--
ALTER TABLE `order_list_product`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_id` (`orders_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Индексы таблицы `payment_method`
--
ALTER TABLE `payment_method`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `point_of_issue`
--
ALTER TABLE `point_of_issue`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id`),
  ADD KEY `provider` (`provider`),
  ADD KEY `category` (`category`);

--
-- Индексы таблицы `product_category`
--
ALTER TABLE `product_category`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `product_comments`
--
ALTER TABLE `product_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `product_evaluation`
--
ALTER TABLE `product_evaluation`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `product_features`
--
ALTER TABLE `product_features`
  ADD PRIMARY KEY (`id`),
  ADD KEY `specifications` (`specifications`),
  ADD KEY `product_id` (`product_id`);

--
-- Индексы таблицы `product_specifications`
--
ALTER TABLE `product_specifications`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `provider`
--
ALTER TABLE `provider`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category` (`category`);

--
-- Индексы таблицы `user_category`
--
ALTER TABLE `user_category`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT для таблицы `employee`
--
ALTER TABLE `employee`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `method_of_obtaining`
--
ALTER TABLE `method_of_obtaining`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `order_list_product`
--
ALTER TABLE `order_list_product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `payment_method`
--
ALTER TABLE `payment_method`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `point_of_issue`
--
ALTER TABLE `point_of_issue`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `product`
--
ALTER TABLE `product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT для таблицы `product_category`
--
ALTER TABLE `product_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT для таблицы `product_comments`
--
ALTER TABLE `product_comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `product_evaluation`
--
ALTER TABLE `product_evaluation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `product_features`
--
ALTER TABLE `product_features`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT для таблицы `product_specifications`
--
ALTER TABLE `product_specifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `provider`
--
ALTER TABLE `provider`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `user_category`
--
ALTER TABLE `user_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`);

--
-- Ограничения внешнего ключа таблицы `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`employee`) REFERENCES `employee` (`id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`payment_method`) REFERENCES `payment_method` (`id`),
  ADD CONSTRAINT `orders_ibfk_3` FOREIGN KEY (`method_of_obtaining`) REFERENCES `method_of_obtaining` (`id`),
  ADD CONSTRAINT `orders_ibfk_4` FOREIGN KEY (`point_of_issue`) REFERENCES `point_of_issue` (`id`),
  ADD CONSTRAINT `orders_ibfk_5` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`);

--
-- Ограничения внешнего ключа таблицы `order_list_product`
--
ALTER TABLE `order_list_product`
  ADD CONSTRAINT `order_list_product_ibfk_1` FOREIGN KEY (`orders_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_list_product_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`);

--
-- Ограничения внешнего ключа таблицы `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `product_ibfk_2` FOREIGN KEY (`provider`) REFERENCES `provider` (`id`),
  ADD CONSTRAINT `product_ibfk_3` FOREIGN KEY (`category`) REFERENCES `product_category` (`id`);

--
-- Ограничения внешнего ключа таблицы `product_comments`
--
ALTER TABLE `product_comments`
  ADD CONSTRAINT `product_comments_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`),
  ADD CONSTRAINT `product_comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`);

--
-- Ограничения внешнего ключа таблицы `product_evaluation`
--
ALTER TABLE `product_evaluation`
  ADD CONSTRAINT `product_evaluation_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`),
  ADD CONSTRAINT `product_evaluation_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`);

--
-- Ограничения внешнего ключа таблицы `product_features`
--
ALTER TABLE `product_features`
  ADD CONSTRAINT `product_features_ibfk_1` FOREIGN KEY (`specifications`) REFERENCES `product_specifications` (`id`),
  ADD CONSTRAINT `product_features_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`);

--
-- Ограничения внешнего ключа таблицы `user`
--
ALTER TABLE `user`
  ADD CONSTRAINT `user_ibfk_1` FOREIGN KEY (`category`) REFERENCES `user_category` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
