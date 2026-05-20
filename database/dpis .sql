-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 11, 2024 at 07:37 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dpis`
--

-- --------------------------------------------------------

--
-- Table structure for table `disasters`
--

CREATE TABLE `disasters` (
  `disaster_id` int(11) NOT NULL,
  `disaster_name_E` varchar(100) NOT NULL,
  `disaster_name_M` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `disasters`
--

INSERT INTO `disasters` (`disaster_id`, `disaster_name_E`, `disaster_name_M`) VALUES
(1, 'Earthquake', 'မြေငလျင်'),
(2, 'Flood', 'ရေကြီးခြင်း'),
(3, 'Storm', 'မုန်တိုင်း'),
(4, 'Wildfire', 'တောမီး'),
(5, 'Landslide', 'မြေပြိုကျခြင်း'),
(12, 'Tornado', 'လေဆင်နှာမောင်း');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `feedback_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `feedback_text` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `info`
--

CREATE TABLE `info` (
  `info_id` int(11) NOT NULL,
  `title` varchar(50) NOT NULL,
  `info_text` varchar(500) NOT NULL,
  `img_url` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `info`
--

INSERT INTO `info` (`info_id`, `title`, `info_text`, `img_url`) VALUES
(1, ' ပုဂံမြေငလျင် (1975)', ' မန္တလေးတိုင်းဒေသကြီး၊ ပုဂံ \r\n နာမည်ကျော် ဘုရားပေါင်းများစွာ ပျက်စီးခဲ့ပြီး ပြုပြင်မွမ်းမံချက်များ လိုအပ်ခဲ့သည်။ ', 'uploads/baganearthquake.jpg'),
(2, ' ကချင်ပြည်နယ် တောမီးလောင်ခြင်း (2016)', 'သစ်တောဧရိယာများ အများအပြား ပျက်စီးခဲ့ပြီး အလွန်ကြီးမားသော သဘာဝပတ်ဝန်းကျင် ထိခိုက်မှုများ ဖြစ်ပေါ်ခဲ့သည်။', 'uploads/wildfire.jpg'),
(3, 'ဖားကန့်မြေပြိုမှု (2020)', ' မြန်မာနိုင်ငံ မြောက်ပိုင်းရှိ ဖားကန့် ကျောက်စိမ်းတွင်းတစ်ခုတွင်ကြာသပတေးနေ့က မြေပြိုမှုကြောင့် အနည်းဆုံး လူ ၁၂၃ ဦး သေဆုံးခဲ့သည်။\r\n“ကျောက်စိမ်းတွင်းလုပ်သားတွေဟာ ရွှံ့လှိုင်းတွေကြောင့် မြုပ်သွားတယ်” ဟု မီးသတ်ဌာနမှ ထုတ်ပြန်ချက်တွင် ဖော်ပြထားသည်။', 'uploads/landslide.jpg'),
(4, 'ပဲခူးတိုင်း ရေကြီးခြင်း (2015)', 'လူပေါင်းများစွာထိခိုက်မှု၊ စိုက်ပျိုးရေးဧရိယာများနှင့် မြိုပြနေရာများအတွက် အကြီးအကျယ်သော ပျက်စီးမှုများ။', 'uploads/flood.jpg'),
(5, 'နာဂစ်မုန်တိုင်း (2008)', 'အိန္ဒိယသမုဒ္ဒရာမှ ထွက်ခွာ၍ အဓိကထိခိုက်သည့်နေရာမှာ အဲယားဝေ (Irrawaddy) စိမ်းတွင်းပင်လယ်ရိုးတန်း (Delta) ဖြစ်သည်။၁၃၀,၀၀၀ ကျော်သော လူဦးရေ သေဆုံးပြီး အိမ်အခြေများနှင့် စိုက်ပျိုးရေးဧရိယာများ အကြီးအကျယ်ပျက်စီးခဲ့သည်။', 'uploads/storm.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `techniques`
--

CREATE TABLE `techniques` (
  `technique_id` int(11) NOT NULL,
  `disaster_id` int(11) NOT NULL,
  `stage` varchar(50) NOT NULL,
  `description_E` varchar(500) DEFAULT NULL,
  `description_M` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `techniques`
--

INSERT INTO `techniques` (`technique_id`, `disaster_id`, `stage`, `description_E`, `description_M`) VALUES
(1, 1, 'before', 'A safe place must be known in every room. under the sturdy desk; under the bed the corners of the room; The area adjacent to the inner wall (or pillar) Under the door frame, etc., should be studied and selected in advance, and to enter these safe areas. Be trained to protect yourself.', 'အခန်းတိုင်းတွင် လုံခြုံသောနေရာကို သိရှိထားရမည်။ ခိုင်ခံ့သောစားပွဲခုံအောက်၊ ကုတင်အောက်၊ အခန်း၏ထောင့် နေရာများ၊ အတွင်းနံရံ (သို့မဟုတ်) တိုင်နှင့်ကပ်လျက်နေရာ၊ တံခါးဘောင်အောက် စသည်ဖြင့် ကြိုတင်လေ့လာရွေးချယ်ထားသင့်ပြီး လုံခြုံမှုရှိနိုင် သော နေရာများသို့ ဝင်ရန်၊ အကာအကွယ်ယူရန်လေ့ကျင့်ထားပါ။'),
(2, 1, 'before', 'windows in buildings; Mirrors hanging items; Elevated/reclinable furniture; Be aware of potentially dangerous areas such as shelves with lots of items.', 'အဆောက်အအုံများအတွင်း ပြတင်းပေါက်များ၊ မှန်များ၊ တွဲလောင်းချိတ်ထားသောပစ္စည်းများ၊ မြင့်သော/ယိုင်လဲနိုင်သော ပရိဘောဂများ၊ ပစ္စည်းများစွာတင်ထားသော စင်များ စသည့် အန္တရာယ်ရှိနိုင်သော နေရာများကို သိရှိထားပါ။'),
(3, 1, 'before', 'escape routes inside the building; backup routes; Learn about emergency exits in advance.', 'အဆောက်အအုံအတွင်းမှ ထွက်ပြေးရန်လမ်းကြောင်းများ၊ အရန်လမ်းကြောင်းများ၊ အရေးပေါ် ထွက်ပေါက်များကို ကြိုတင်လေ့လာသိရှိထားပါ။'),
(4, 1, 'before', 'Electric main switch, Test and practice shutting off gas tanks/pipes.', 'လျှပ်စစ်မိန်းခလုတ်ချခြင်း၊ ဓါတ်ငွေ့အိုးများ/ပိုက်များ ပိတ်ခြင်းတို့ကို စမ်းသပ်လေ့ကျင့်ထားပါ။'),
(5, 1, 'before', 'Heavy coats, Keep other furniture close to the walls to prevent it from tipping over and damaging it. Large and heavy items By placing breakable items in the lower part, falling; Protect from harm. Heavy items such as large mirrors, beds, Attach away from living areas such as benches.', 'လေးလံသည့် ဘီရိုကြီးများကို နံရံများနှင့်တွဲကပ်ထားပါ။ ကြီးမားလေးလံသည့်ပစ္စည်းများ၊ ကွဲတတ်သောပစ္စည်းများကို အနိမ့် ပိုင်းတွင်ထားရှိခြင်းဖြင့် ပြုတ်ကျခြင်း၊ ထိခိုက်နိုင်ခြင်းတို့မှကာကွယ်ပါ။ ကြည့်မှန်ကြီးများ စသည့် လေးလံသည့်ပစ္စည်းများကို အိပ်ယာ၊ ခုံတန်းရှည် စသည့် လူနေထိုင် လဲလျောင်းရာနေရာတို့နှင့် ဝေးရာတွင် ချိတ်ပါ။'),
(6, 1, 'before', 'important documents; emergency food drinking water flashlight battery radio first aid supplies; Collect emergency supplies such as medicines in advance and keep them ready.', 'အရေးကြီးစာရွက်စာတမ်းများ၊ အရေးပေါ်အစားအစာ၊ သောက်ရေ၊ ဓါတ်မီး၊ ဓါတ်ခဲ၊ ရေဒီယို၊ ရှေးဦးသူနာပြုပစ္စည်းများ၊ ဆေးဝါး စသည့် အရေးပေါ်သုံးပစ္စည်းများ ကြိုတင်စုစည်း၍ အဆင့်သင့်ထားရှိပါ။'),
(7, 1, 'during', 'Do not be afraid; be aware Be calm.If you are in the building, stay inside. If you are outside, stay outside. Most of the victims fled from the building during the earthquake; Because of running inside.', 'ကြောက်ရွံ့ထိတ်လန့်မှုမဖြစ်ပါနှင့်၊ သတိရှိပါ၊ တည်ငြိမ်မှုရှိပါ။အဆောက်အအုံထဲတွင်ရှိနေပါက အထဲတွင်သာနေပါ။ အပြင်တွင်ရောက်ရှိနေပါက အပြင်တွင် သာဆက်၍နေပါ။ ထိခိုက်မှုအများစုသည် ငလျင်လှုပ်စဉ် အဆောက်အအုံအတွင်းမှ ထွက်ပြေး ခြင်း၊ အတွင်းသို့ပြေးဝင်ခြင်းတို့ကြောင့် ဖြစ်ပါသည်။'),
(8, 1, 'during', 'Sit down to protect yourself from the risk of falling during an earthquake. Protect the head first. Hold firmly to the strongest place.', 'ငလျင်လှုပ်ခတ်ပါက လဲကျသွားနိုင်သည့်အန္တရာယ်မှ ကာကွယ်ရန် ထိုင်ချပါ။ ဦးခေါင်းကို ဦးစားပေး အကာအကွယ်ယူပါ။အခိုင်အမာဆုံးနေရာကိုမြဲမြံစွာကိုင်ထားပါ။'),
(9, 1, 'during', 'If there is an earthquake while the oven is in use, turn off the light switches. Extinguish the flame.', 'မီးဖိုအသုံးပြုနေစဉ် ငလျင်လှုပ်ပါက မီးခလုတ်များပိတ်ပါ။ မီးတောက်ကိုငြိှမ်းပါ။'),
(10, 1, 'during', 'If you must leave the building, leave in an orderly manner. Rushing out can be even more dangerous. Do not use elevators. Just go down the stairs. Do not jump from tall buildings.', 'အဆောက်အအုံမှ ထွက်ခွာရမည်ဆိုပါက စနစ်တကျထွက်ခွာပါ။ အလောတကြီး ပြေးထွက် ခြင်းသည် ပို၍ အန္တရာယ်များနိုင်သည်။ ဓါတ်လှေခါးများအသုံးမပြုပါနှင့်။ ရိုးရိုးလှေခါးမှ ဆင်းပါ။ အထပ်မြင့်အဆောက်အအုံများမှ ခုန်မချပါနှင့်။'),
(11, 1, 'during', 'If outside the building, buildings, trees billboards, power lines pylons, Bridges slopes, Avoid living near rivers. Stay in the fields.', 'အဆောက်အအုံပြင်ပတွင် ဖြစ်နေပါက အဆောက်အအုံများ၊ သစ်ပင်များ၊ ဆိုင်ဘုတ်များ၊ ဓာတ်ကြိုးများ၊ ဓာတ်တိုင်များ၊ တံတားများ၊ တောင်စောင်းများ၊ မြစ်ကမ်းများအနီးမှ ရှောင်ရှား နေထိုင်နေပါ။ ကွင်းပြင်များတွင်နေပါ။'),
(12, 1, 'during', 'motorcycle If you are driving, slow down and stop in a safe place.', 'ဆိုင်ကယ်၊ ကားမောင်းနေချိန်ဖြစ်ပါက အရှိန်လျှော့ပြီး ဘေးကင်းရာနေရာတွင် ရပ်ထားပါ။'),
(13, 1, 'during', 'Be aware of the danger of tsunamis for those who live on the coasts.', 'ပင်လယ်ကမ်းစပ်များတွင်နေထိုင်သူများအနေဖြင့် ဆူနာမီအန္တရာယ်ကို သတိပြုပါ။'),
(14, 1, 'after', 'The house where they live whether or not there are cracks in buildings; Check for tilting. If this happens, stay away from those places for a while.', 'မိမိတို့နေထိုင်ရာ အိုးအိမ်၊ အဆောက်အအုံများတွင် အက်ကွဲကြောင်းများ ဖြစ်ပေါ်ခြင်း ရှိ/မရှိ၊ ယိုင်နဲ့ခြင်းရှိ/မရှိ စစ်ဆေးပါ။ ထိုသို့ဖြစ်ပေါ်နေပါက ထိုနေရာများမှ ခေတ္တရှောင်ရှားနေထိုင်ပါ။'),
(15, 1, 'after', 'Check the electrical wiring. Do not touch fallen/broken electrical cords; Report to relevant.', 'လျှပ်စစ်မီးကြိုးများကိုစစ်ဆေးပါ။ ပြုတ်ကျ/ပြတ်ကျနေသော လျှပ်စစ်မီးကြိုးများကို မကိုင် ပါနှင့်၊ သက်ဆိုင်ရာသို့ သတင်းပို့ပါ။'),
(16, 1, 'after', 'After a large earthquake, medium and small earthquakes occur within hours. days It can go on for weeks to months, and the tata buildings are broken. street Bridges were further damaged by subsequent earthquakes. Note that it tends to collapse.', 'ငလျင်ကြီးလှုပ်ပြီးနောက် ငလျင်လတ်နှင့်ငလျင်ငယ်များသည် နာရီပိုင်း၊ ရက်ပိုင်း၊ သီတင်း ပတ်ပိုင်းမှသည် လပိုင်းအထိဆက်လက်ဖြစ်ပွားနိုင်ပြီး ကွဲအက်ချိနဲ့သွားသော တိုက်တာ အဆောက်အအုံများ၊ လမ်း၊ တံတားများသည် နောက်ဆက်တွဲမြေငလျင်များကြောင့် ထပ်မံပျက်စီး၊ ပြိုကျတတ်ကြောင်း သတိပြုပါ။'),
(17, 1, 'after', 'burning Large dams are broken and flooded. landslides, landslides, Be aware of additional hazards such as tsunami waves.', 'မီးလောင်ခြင်း၊ ရေကာတာကြီးများကျိုးပျက်၍ရေလွှမ်းခြင်း၊ တောင်ပြို၊မြေပြိုခြင်း၊ ဆူနာမီ ရေလှိုင်းများရိုက်ခတ်ခြင်းများ စသည့် နောက်ဆက်တွဲအန္တရာယ်များကို သတိပြုပါ။'),
(18, 2, 'before', 'Listen continuously to the weather news. either among family members Phones that can be used to communicate with neighbors Have emergency phone numbers ready.', 'မိုးလေဝသသတင်းများကိုစဉ်ဆက်မပြတ်နားထောင်ပါ။ မိသားစုဝင်အချင်းချင်းသော်လည်းကောင်း၊ အိမ်နီးချင်းများနှင့်သော်လည်းကောင်း ဆက်သွယ်နိုင်မည့် ဖုန်းများ၊ အရေးပေါ်ဆက်သွယ်နိုင်မည့် ဖုန်းနံပါတ် များ အဆင်သင့်ရှိနေပါစေ။'),
(19, 2, 'before', 'families place for emergency evacuation; Pre-arrange routes and family rendezvous.', ' မိသားစုများ၊ အရေးပေါ်ပြောင်းရွှေ့နိုင်ရန်နေရာ၊ လမ်းကြောင်းများနှင့် မိသားစုဆုံရပ်ကို ကြိုတင် သတ်မှတ်ထားပါ။'),
(20, 2, 'before', 'Store perishable items in a dry, high place.', 'ရေစိုပျက်စီးနိုင်သောပစ္စည်းများကို ခြောက်သွေ့၍ မြင့်သောနေရာတွင်ထားရှိပါ။'),
(21, 2, 'before', 'Collect drinking water in advance.', 'သောက်သုံးရေများ ကြိုတင်စုဆောင်းထားပါ။'),
(22, 2, 'before', 'lowland area valley Visually mark areas that may be at risk of flooding, such as drainage ditches.', 'မြေနိမ့်ဒေသ၊ ချိုင့်၊ ရေနုတ်မြောင်းအစရှိသည့် ရေလွှမ်းမိုးပါကအန္တရာယ်ဖြစ်နိုင်သော နေရာများကို မြင်သာသော အမှတ်အသားထားရှိပါ။'),
(23, 2, 'before', 'life jacket ball field an empty air-tight bucket; banana chunks log Prepare emergency life-saving equipment such as a flat tire.', 'အသက်ကယ်အင်္ကျီ၊ ဘောကွင်း၊ လေလုံပိတ်ရေပုံးအလွတ်၊ ငှက်ပျောတုံး၊ သစ်တုံး၊ ကားတာယာ ကျွတ် အစရှိသည့် အရေးပေါ်အသက်ကယ်ပစ္စည်းများကို ကြိုတင်ပြင်ဆင်ထားပါ။'),
(24, 2, 'before', 'mountain areas, strep throat Be aware that heavy rains in the headwaters can cause flash floods throughout the basin.', 'တောင်ပေါ်ဒေသများ၊ ချောင်းဖျား၊ မြစ်ဖျားများတွင် မိုးကြီးပါက မြစ်ဝှမ်းတစ်လျှောက်တွင် လျှပ်တစ်ပြက်ရေကြီးခြင်းများဖြစ်နိုင်ကြောင်း သတိပြုပါ။'),
(25, 2, 'before', 'Phone number to contact again if family members are separated. name neighborhood village Write the contact person in the city, etc. and bring it to every family member.', 'မိသားစုဝင်များ ကွဲကွာသွားပါက ပြန်လည်ဆက်သွယ်ရန် ဖုန်းနံပါတ်၊ အမည်၊ ရပ်ကွက်၊ ကျေးရွာ၊ မြို့ ဆက်သွယ်ရမည့်သူစသည်တို့အား ရေးသားပြီး မိသားစုဝင်တိုင်း ယူဆောင် ထားပါ။'),
(26, 2, 'before', 'If instructed by the relevant government department, move to the selected safe place and take shelter.', ' သက်ဆိုင်ရာအစိုးရဌာန၏ ညွှန်ကြားချက်ရရှိပါက ရွေးချယ်ထားသော ဘေးလွတ်ရာနေရာသို့ ပြောင်း ရွှေ့ခိုလှုံပါ။'),
(27, 2, 'before', 'Rivers in flooded areas The river, due to erosion and collapse of the stream bank Do not go near stream banks.', ' ရေကြီးသောဒေသများတွင် မြစ်၊ ချောင်းကမ်းပါးတိုက်စားပြီး ပြိုကျတက်သောကြောင့် မြစ်၊ ချောင်းကမ်းပါးများအနီးသို့ မသွားပါနှင့်။'),
(28, 2, 'before', 'swimming unnecessarily in water, Do not take walks.', ' ရေထဲတွင် မလိုအပ်ဘဲ ရေကူးခြင်း၊ လမ်းလျှောက်ခြင်းများ မပြုလုပ်ပါနှင့်။'),
(29, 2, 'before', 'Do not use wet electrical equipment.', 'ရေစိုနေသော လျှပ်စစ်ပစ္စည်းများကို အသုံးမပြုပါနှင့်။'),
(30, 2, 'before', 'Be aware that flash flooding is possible. A flash flood takes very little time to dodge. Be more careful at night.', 'လျှပ်တပြက်ရေကြီးခြင်းများ ဖြစ်ပေါ်နိုင်သည်ကို သတိ ပြုပါ။ လျှပ်တပြက်ရေကြီးခြင်းသည် ရှောင်တိမ်းရန် အချိန်အလွန်နည်းပါသည်။ ညအချိန်များတွင် ပိုမိုဂရုပြု နေထိုင်ပါ။'),
(31, 2, 'before', 'If you inevitably have to wade through water, try to prop yourself up with a stick.', 'မလွှဲမရှောင်သာ ရေထဲဖြတ်လျှောက်ရပါက တုတ်ဖြင့် စမ်းထောက်ပြီးသွားပါ။'),
(32, 2, 'before', 'Beware of the danger of snakes and poisonous creatures.', ' မြွေနှင့်အဆိပ်ရှိသောသတ္တဝါများ၏ အန္တရာယ်ကို သတိပြုပါ။'),
(33, 2, 'before', 'Keep important documents safe', 'အရေးကြီးတဲ့ စာရွက်စာတမ်းတွေကို လုံခြုံအောင်သိမ်းဆည်းပါ'),
(34, 2, 'before', 'Bring hand sanitizer in advance. Prepare necessary medical equipment, store food, flashlight, radio battery, and hand sanitizer that don\'t need extra water.', 'ရေသန့်ဆေးကြိုဆောင်ထားပါ.လိုအပ်မယ့်ဆေးဝါးအသုံးအဆောင်တွေ ပြင်ဆင်ထားပါစားစရာတွေ သိုလှောင်ထားပါ လက်နှိပ်ဓာတ်မီး ရေဒီယို ဓာတ်ခဲအပိုရေမလိုလက်သန့်ဆေးရည် စတာတွေကို ပြင်ဆင်ထားသင့်ပါတယ်။'),
(35, 2, 'during', 'Turn off utilities at the main switches or valves if instructed to do so. Disconnect electrical appliances. Do not touch electrical equipment if you are wet or standing in water.', 'ပင်မခလုတ်များ သို့မဟုတ် အဆို့ရှင်များတွင် အသုံးဝင်မှုများကို ပိတ်ပါ။ လျှပ်စစ်ပစ္စည်းများ အဆက်ဖြတ်ပါ။ ရေစိုနေပါက သို့မဟုတ် ရေတွင်ရပ်နေပါက လျှပ်စစ်ပစ္စည်းများကို မကိုင်ပါနှင့်။'),
(36, 2, 'during', 'Before eating and after eating, clean your hands with hand sanitizer', 'အစားမစားခင်စားပြီးချိန်တွေမှာ လက်ကို ရေမလိုလက်သန့်ဆးရည်သုံးပြီး သန့်စင်ပါ'),
(37, 2, 'during', 'Use only stored water', 'သိုလှောင်ထားတဲ့ရေကိုပဲ အသုံးပြုပေးပါ'),
(38, 2, 'during', 'Listen to the radio', 'ရေဒီယိုကို နားထောင်ပေးပါ'),
(39, 2, 'during', 'Do not walk through flooded water, do not use flooded water', 'ရေကြီးနေတဲ့ရေထဲကို ဖြတ်မလျှောက်ပါနဲ့ ,ရေကြီးနေတဲ့ ရေတွေကို မသုံးပါနဲ့'),
(40, 2, 'during', 'Don\'t eat sweet foods, take care not to get bitten by mosquitoes.', 'ဝမ်းနူးစာတွေမစားပါနဲ့ ,ခြင်ကိုက်မခံရအောင်ဂရုစိုက်ပါ။'),
(41, 2, 'after', 'Is there any damage to the house?  Make sure there is no.', 'အိမ်မှာ ပျက်စီးမှုတစ်စုံတရာ ရှိ၊ မရှိသေချာစစ်ဆေးပါ'),
(42, 2, 'after', 'Go to dark places with a flashlight', 'မှောင်တဲ့နေရာတွေကို လက်နှိပ်ဓာတ်မီးနဲ့သွားပါ'),
(43, 2, 'after', ' Do not reuse water during floods', 'ရေကြီးတုန်းက ရေတွေကို ပြန်မသုံးပါနဲ့'),
(44, 2, 'after', ' Use after chlorination of water', 'ရေတွေကို ကလိုရင်းခတ်ပြီးမှ သုံးပါ'),
(45, 2, 'after', 'Do not turn on the electrical lights immediately after the water has drained', 'ရေကျပြီးသွားချိန်မှာ လျှပ်စစ်မီးတွေကို အလောတကြီးမဖွင့်ပါနဲ့'),
(46, 2, 'after', 'Make sure the house is clean.  Use disinfectants if necessary', 'နေအိမ်ကို သေချာသန့်ရှင်းသွားအောင် လုပ်ပါ၊ လိုအပ်ရင် ပိုးသတ်ဆေးတွေသုံးပါ'),
(47, 2, 'after', 'Long boots when cleaning  Wear gloves', 'သန့်ရှင်းရေးလုပ်တဲ့အခါ လည်ရှည်ဖိနပ်၊ လက်အိတ်တွေဝတ်ပါ'),
(48, 2, 'after', 'Clean all utensils used during bathing.  Disinfect if necessary', 'ရေတက်စဉ်ကအသုံးပြုထားတဲ့ အသုံးအဆောင်တွေအားလုံးကို သန့်စင်ပါ၊ လိုအပ်ရင် ပိုးသတ်တာမျိုးတွေလုပ်ပါ'),
(49, 2, 'after', 'Eat nutritious food and Give yourself a full rest.', 'အာဟာရပြည့်ဝအောင် စားသုံးပါ , ပြည့်ပြည့်ဝဝအနားယူပေးပါ'),
(50, 2, 'after', 'Do not eat food that is not clean', 'သန့်ရှင်းမှုအားနည်းတဲ့ အစားအသောက်တွေမစားပါနဲ့'),
(51, 2, 'after', ' Be sure to take care of the source of water you will use.', 'အသုံးပြုမယ့် ရေအရင်းအမြစ်ကို သေချာဂရုစိုက်ပါ။'),
(52, 3, 'before', 'To listen carefully to the weather news.', 'မိုးလေဝသသတင်းများကိုဂရုစိုက်နားထောင်ရန်။'),
(53, 3, 'before', 'To determine the nearest storm shelter building in advance and to find the fastest way to reach that place safely.', 'မိမိနှင့်အနီးဆုံးတည်ရှိသောမုန်တိုင်းခိုအဆောက်အဦးကိုကြိုတင်သတ်မှတ်ထားရှိရန်နှင့်ထိုနေရာသို့ဘေးအန္တရာယ်ကင်းရှင်းစွာဖြင့်အမြန်ဆုံးရောက်ရှိနိုင်မည့်လမ်းကြောင်းကိုကြိုတင်ရှာဖွေထားရန်။'),
(54, 3, 'before', 'Don\'t listen to rumours.', 'ကောလဟာလသတင်းများကိုနားမထောင်မိရန်။'),
(55, 3, 'before', 'Prepare a backup emergency manual that includes important items.', 'အရေးကြီးပစ္စည်းများပါဝင်သည့် အရေးပေါ်လက်စွဲအသုံးအဆောင်အရန်သင့်ကြိုတင်ပြင်ဆင်ထားရန်။'),
(56, 3, 'before', 'Prepare a backup emergency manual that includes important items.', 'မိမိအိမ်အားသေချာစွာစစ်ဆေး၍ခိုင်ခန့်မှုမရှိသည်များကိုခိုင်ခံ့အောင်အားဖြည့်ပြုပြင်ထားရန်။'),
(57, 3, 'before', 'To clean the branches and branches that may break in the house and yard in advance.', 'အိမ်၊ခြံဝင်းအတွင်းကျိုးပဲ့နိုင်သည့်အကိုင်း၊အခက်လက်များကိုကြိုတင်ခုတ်ထွင်ရှင်းလင်းထားရန်။'),
(58, 3, 'before', 'If one\'s area is affected by storm surges, high ground, search for shelters such as storm shelters in advance.', 'မိမိအရပ်ဒေသသည်မုန်တိုင်းဒီရေလှိုင်းဒဏ်ကျရောက်နိုင်သည့်ဒေသဖြစ်လျှင်ကုန်းမြင့်နေရာ၊ မုန်တိုင်းခိုအဆောက်အဦး စသည့်ပုန်းခိုရန်နေရာအားကြိုတင်ရှာဖွေသတ်မှတ်ထားရန်။'),
(59, 3, 'before', 'The rescue team to be contacted in an emergency, the emergency team, phone numbers of groups where information can be obtained.', 'အရေးပေါ်ဆက်သွယ်ရမည့်ကယ်ဆယ်ရေးအဖွဲ့၊အရေးပေါ်အဖွဲ့၊သတင်းအချက်အလက်ရရှိနိုင်မည့်အဖွဲ့များ၏ဖုန်းနံပါတ်၊နေရပ်လိပ်စာတို့ကိုအလွယ်တကူထားရှိရန်။'),
(60, 3, 'before', 'To collect dry food, emergency medicine, suitable protective equipment.', 'အစာအခြောက်များ၊အရေးပေါ်ဆေးဝါးများ၊သင့်လျှော်သည့်အကာအကွယ်ပစ္စည်းများကိုစုဆောင်းထားရန်။'),
(61, 3, 'before', 'Prepare and train for emergency search and rescue activities in advance.', 'အရေးပေါ်ရှာဖွေခြင်း၊ကယ်ဆယ်ခြင်းလုပ်ငန်းများကိုကြိုတင်ပြင်ဆင်လေ့ကျင့်ထားရန်။'),
(62, 3, 'during', 'To cut off all connections to electricity and gas pipelines.', 'လျှပ်စစ်မီးများ၊ဓါတ်ငွေ့ပိုက်လိုင်းများအားလုံးကိုဆက်သွယ်မှုများဖြတ်တောက်ပစ်ရန်။'),
(63, 3, 'during', 'Under strong tables and beds, if there is a situation where the dependent building may collapse due to strong winds to live in refuge, to cling to a pillar that is strong and fast.', 'လေပြင်းဒဏ်ကြောင့်မိမိမှီခိုရာအဆောက်အဦးပြိုကျနိုင်သည့်အနေအထားရှိပါကခိုင်ခန့်သည့်စားပွဲ၊ကုတင်များ၏အောက်တွင်ခိုလှုံနေထိုင်ရန်၊ခိုင်ခန့်မြဲမြန်သည့်တိုင်တစ်ခုကိုတွယ်ဖက်ထားရန်။'),
(64, 3, 'during', 'Going out to sea and fishing when there are storm warnings that indicate severe conditions not to make too many.', 'ဆိုးဝါးပြင်းထန်သည့်အခြေအနေကိုဖော်ပြထားသည့်မုန်တိုင်းသတိပေးချက်များရရှိလာသောအခါပင်လယ်ပြင်ထွက်၍ငါးဖမ်းခြင်းများမပြုုလုပ်ရန်။'),
(65, 3, 'during', 'To move to shelters as soon as possible in storm shelters.', 'မုန်တိုင်းခိုအဆောက်အဦးများသို့အမြန်ဆုံးပြောင်းရွှေ့ခိုလှုံရန်။'),
(66, 3, 'during', 'If you constantly listen to the latest news releases on the radio.', 'ရေဒီယိုဖြင့်နောက်ဆုံးသတင်းထုတ်ပြန်ချက်များကိုအဆက်မပြတ်ဖမ်းယူနားထောင်ရန်။'),
(67, 3, 'during', 'To wait in a safe place until the relevant storm safety announcement is issued.', 'သက်ဆိုင်ရာမှမုန်တိုင်းအန္တရာယ်ကင်းရှင်းကြောင်းကြေငြာချက်ထုတ်ပြန်သည်အထိအန္တရာယ်ကင်းသည့်နေရာတွင်စောင့်ဆိုင်းရန်။'),
(68, 3, 'during', ' If you are driving during a storm, stop the car in a place away from the sea, big trees, electric power.', 'မုန်တိုင်းကျရောက်ချိန်ကားမောင်းနေပါကကားကိုရပ်တန့်ထားရန်၊ပင်လယ်ပြင်မှကွာလှမ်းသောနေရာ၊သစ်ပင်ကြီးများ၊လျှပ်စစ်ပါဝါလိုင်းများ၊ရေလှောင်ကန်များနှင့်ဝေးကွာပါကကားအတွင်း၌နေရန်။'),
(69, 3, 'after', 'Don\'t go out until it is announced that the danger of the storm has cleared.', 'သက်ဆိုင်ရာမှမုန်တိုင်းအန္တရာယ်ကင်းရှင်းပြီဖြစ်ကြောင်းမကြေငြာမချင်းအပြင်မထွက်ရန်။'),
(70, 3, 'after', 'To check whether there is gas leakage or not, not to use wet electrical equipment.', 'ဓါတ်ငွေ့များယိုစိမ့်မှုရှိ၊မရှိစစ်ဆေးရန်၊ရေစိုနေသောလျှပ်စစ်ပစ္စည်းများကိုအသုံးမပြုရန်။'),
(71, 3, 'after', 'To listen carefully to the news and suggestions that will be announced by the relevant party.', 'သက်ဆိုင်ရာမှကြေငြာပေးမည့်သတင်းနှင့်အကြံပြုချက်များကိုဂရုစိုက်နားထောင်ရန်။'),
(72, 3, 'after', ' Willingness not to return early without advice from the relevant authorities so that rescue services can be carried out as soon as possible return only from the designated route.', 'မိမိအားကယ်ဆယ်ဆောင်ရွက်ပေးဖို့လိုအပ်ပါကစောစီးစွာဆောင်ရွက်နိုင်ရန်မိမိအိမ်သို့သက်ဆိုင်ရာမှအကြံမပြုမခြင်းဆန္ဒစောပြီးမပြန်ရန်၊ပြန်ပါကလည်းသတ်မှတ်ထားသည့်လမ်းကြောင်းမှသာပြန်ရန်။'),
(73, 3, 'after', ' If you have to travel by road, be especially careful about the danger of snakes.', 'ကုန်းလမ်းခရီးသွားရပါကမြွေအန္တရာယ်အထူးသတိထားရန်။'),
(74, 3, 'after', 'Be careful not to touch or touch the downed electric wires on the side of the road and notify the nearest electricity office.', 'လမ်းဘေးတွင်ပြတ်ကျနေသောလျှပ်စစ်ကြိုးများကိုမကိုင်မိ၊မထိမိရန်သတိပြုပြီးနီးစပ်ရာလျှပ်စစ်ရုံးသို့အကြောင်းကြားရန်။'),
(75, 3, 'after', 'Be aware of fire hazards.', 'မီးဘေးအန္တရာယ်သတိပြုရန်။'),
(76, 3, 'after', 'Watch out for diarrhea and diarrhea.', 'ဝမ်းပျက်၊ဝမ်းလျှောရောဂါသတိပြုရန်။'),
(77, 3, 'after', 'To assist in relief operations.', 'ကယ်ဆယ်ရေးလုပ်ငန်းများတွင်ကူညီဆောင်ရွက်ရန်။'),
(78, 4, 'before', ' Develop fire risk management plans for areas prone to fires.', 'မီးလောင်မှုအန္တရာယ်ရှိသော ဒေသများအတွက် မီးဘေးအန္တရာယ်စီမံကိန်းများ စီစဉ်ထားပါ။'),
(79, 4, 'before', 'Clear firebreaks and remove dry underbrush in forests to reduce the risk of fire in vulnerable environments.', 'မီးလောင်မှုအန္တရာယ်ရှိသောပတ်ဝန်းကျင်မှ ကင်းစေသည့် သစ်တောထဲရှိ ခြံဝင်းများ၊ မီးစွန်သစ်များကို ဖယ်ရှားပါ။'),
(80, 4, 'before', 'Carefully monitor and restrict the use of flammable materials in fire-prone areas to prevent fires.', ' မီးလောင်မှုအန္တရာယ်ရှိသော ဒေသများတွင် မီးဖိုသုံးပစ္စည်းများကို အသုံးပြုခြင်းမရှိအောင် သေချာစွာစောင့်ကြည့်ပါ။'),
(81, 4, 'before', 'Conduct inspections in coordination with relevant government agencies, especially during seasons when weather conditions increase fire risks.', 'ရာသီဥတုကြောင့် မီးလောင်မှု အန္တရာယ်ရှိမှုရှိပါက မီးလောင်မှုများကို သက်ဆိုင်ရာ အစိုးရဌာနများမှ စစ်ဆေးပါ။'),
(82, 4, 'before', 'Conduct inspections in coordination with relevant government agencies, especially during seasons when weather conditions increase fire risks.', 'ဒေသခံများကို မီးလောင်မှု အန္တရာယ်များနှင့် ကာကွယ်ရန် နည်းလမ်းများကို ပညာပေးပွဲများနှင့် လုပ်ငန်းများပြုလုပ်ပါ။'),
(83, 4, 'before', 'Employ early warning systems and fire prevention technologies to detect and manage fire risks promptly.', 'ဒေသခံများကို မီးလောင်မှု အန္တရာယ်များနှင့် ကာကွယ်ရန် နည်းလမ်းများကို ပညာပေးပွဲများနှင့် လုပ်ငန်းများပြုလုပ်ပါ။'),
(84, 4, 'before', ' Ensure that evacuation routes and safe zones are cleared and ready for use in case of a fire outbreak.', 'မီးလောင်မှုဖြစ်ပွားပါက လူတွေထွက်ပြေးနိုင်ရန် နယ်မြေများ ရှင်းလင်းထားခြင်း။'),
(85, 4, 'during', ' Follow the latest updates and guidelines in the affected areas. Adhere to the instructions provided by fire control and security teams.', ' မီးလောင်မှုဒေသအတွင်းနောက်ဆုံးရသတင်းများနှင့် သတ်မှတ်ချက်များကို လိုက်နာပါ။ မီးကို ထိန်းချုပ်မှုနှင့်လုံခြုံရေးတပ်ဖွဲများပေးသော ညွှန်ကြားချက်များကို လိုက်နာပါ။'),
(86, 4, 'during', 'Organize the relocation of families from the affected areas to safe locations and designate emergency shelters.', 'မီးလောင်မှုဒေသမှ မိသားစုများကို လုံခြုံသောနေရာသို ရွှေ့ပြောင်းခြင်းနှင့် အရေးပေါ်နေရာများကို သတ်မှတ်ထားပါ။'),
(87, 4, 'during', 'Manage and distribute necessary emergency supplies, such as bathing supplies, food, and medicine, for use during emergency situations.', 'အရေးပေါ်အခြေအနေများတွင် အသုံးပြုရန် လိုအပ်သော စွန့်ပစ်ရေးကိရိယာများ (ရေချိုးခြင်းပစ္စည်းများ၊ အစားအစာများ၊ ဆေးဝါးများ) အားစီမံဆောင်ရွက်ပါ။'),
(88, 4, 'during', 'Utilize fire hazard indicators, radios, televisions, and other technology to provide the public with updates and warnings about the fire conditions.', 'လူထုကို အရေးပေါ်မီးလောင်မှုအခြေအနေများနှင့် သတိပေးမှုများပြုလုပ်ရန် မီးအန္တရာယ်အချက်ပြ နည်းပညာများ၊ ရေဒီယို၊ တယ်လီဗစ်ရှင် စသည်တိုအား အသုံးပြုပါ။'),
(89, 4, 'during', 'Prepare water transport systems for fire departments and related organizations, including water storage tanks and fire extinguishing equipment.', 'မီးသတ်ဌာနများ၊ အဖွဲအစည်းများအား ရေခဲသေတ္တာများ၊ မီးမီးသတ်ခြင်းများအတွက် ရေသယ်ယူရေးစနစ်များ စီစဉ်ထားရှိပါ။'),
(90, 4, 'during', 'Ensure that routes in the fire-affected areas are sufficiently cleared. Repair and maintain access routes to facilitate movement.', ' မီးလောင်မှုဖြစ်သောနေရာများမှ နယ်မြေများအား အလုံအလောက်ရှင်းလင်းပေးပါ။ မီးလောင်မှုဒေသများရှိလမ်းကြောင်းများကို ပြန်လည်ပြင်ဆင်ပေးပါ။'),
(91, 4, 'during', 'Conduct public awareness and training sessions on the dangers of fire conditions and preventive measures against fires.', 'လူထုအား မီးလောင်မှုအန္တရာယ်အခြေအနေများနှင့် မီးလောင်မှုကာကွယ်ရေးအတွက် အသိပေးသင်ကြားမှုများ ပြုလုပ်ပေးပါ။'),
(92, 4, 'after', 'Conduct comprehensive surveys of the affected areas to assess the extent of damage and casualties, and compile detailed reports.', 'မီးလောင်မှုဒေသအတွင်းရှိ ထိခိုက်ပျက်စီးမှုများအား အစုံစမ်း၍ တင်ပြချက်များပြုစုပါ။'),
(93, 4, 'after', 'Develop and implement active reforestation plans, along with other rehabilitation projects to restore the ecosystem and community livelihoods.', 'သစ်ပင်စိုက်ပျိုးရေးလုပ်ငန်းများ စီစဉ်ခြင်းနှင့် ပြန်လည်နယူးထူထောင်ရေးလုပ်ငန်းများ ဆောင်ရွက်ရန်အတွက် အစီအစဉ်များကို တက်ကြွစွာလုပ်ဆောင်ပါ။'),
(94, 4, 'after', 'Assess the safety and security conditions of the local population, providing necessary assistance where required.', 'ဒေသခံများ၏ ဘေးကင်းလုံခြုံရေး အခြေအနေများကို စစ်ဆေးခြင်းနှင့် လိုအပ်သည့် ကူညီမှုများပေးပါ။'),
(95, 4, 'after', 'Organize cleanup operations to remove debris and materials destroyed by the fire.', ' မီးလောင်မှုကြောင့် ပျက်စီးသွားသော ပစ္စည်းများကို သန့်ရှင်းရေးလုပ်ဆောင်ပါ။'),
(96, 4, 'after', 'Organize cleanup operations to remove debris and materials destroyed by the fire.', 'လူထုအား စားစရာ၊ ရေရှင်း၊ အိပ်ယာနှင့် ကျန်းမာရေးစောင့်ရှောက်မှုများအတွက် အရေးပေါ်အကူအညီများပေးပါ။'),
(97, 4, 'after', 'Focus on water flow management and soil conservation efforts to prevent erosion and further environmental damage.', ' ရေစီးကြောင်းများနှင့် မြေပြင်ထိန်းသိမ်းရေးလုပ်ငန်းများကို အထူးပြုလုပ်ပါ။'),
(98, 4, 'after', 'Implement educational programs and technology-driven solutions to inform and prepare the community on future fire prevention and early warning systems.', 'အနာဂတ်အတွက် တောမီးလောင်မှုမှ ကာကွယ်ရေးနည်းလမ်းများနှင့် သတိပေးခြင်းများကို နည်းပညာဆိုင်ရာ အသိပညာပေး သင်တန်းများနှင့် လုပ်ဆောင်ပါ။'),
(99, 4, 'after', 'Collaborate with government agencies and environmental organizations to establish effective strategies for overcoming natural disasters.', 'အနာဂတ်အတွက် တောမီးလောင်မှုမှ ကာကွယ်ရေးနည်းလမ်းများနှင့် သတိပေးခြင်းများကို နည်းပညာဆိုင်ရာ အသိပညာပေး သင်တန်းများနှင့် လုပ်ဆောင်ပါ။'),
(100, 5, 'before', 'In areas prone to landslides, ensure that all construction activities adhere to the necessary and correct practices and standards.', 'မြေပြိုခြင်းဖြစ်နိုင်မှုရှိသည့်ဒေသများတွင် ဆောက်လုပ်ရေးလုပ်ငန်းများအတွက် လိုအပ်သည့်နှင့် မှန်ကန်သော လုပ်ထုံးလုပ်နည်းများနှင့် စံနှုန်းများကိုလိုက်နာရမည်။'),
(101, 5, 'before', 'One of the main causes of landslides is rainfall. Therefore, it\'s important to monitor weather conditions and issue warnings in advance for heavy rainfall.', 'မြေပြိုခြင်းများအတွက် အဓိကအကြောင်းရင်းတစ်ခုမှာ မိုးရွာခြင်းဖြစ်သည်။ ထိုကြောင့် ရာသီဥတုအခြေအနေများကို အမြဲလိုက်နာကြည့်ရှုပြီး အားကောင်းသော မိုးရွာမည့်အခြေအနေများကို ကြိုတင်သတိပေးချက်များ ထုတ်ပြန်ရန်လိုအပ်သည်။'),
(102, 5, 'before', ' In areas where landslides are likely, it is essential to regularly monitor and check for changes in the terrain and the condition of the trees.', 'မြေပြိုခြင်းဖြစ်နိုင်ချေများသောဒေသများတွင် မြေမျက်နှာပြင်ပြောင်းလဲမှုများ၊ သစ်ပင်များရဲ့အနေအထားပြောင်းလဲမှုများကို နေ့စဉ်စောင့်ကြည့်စစ်ဆေးရန်လိုအပ်သည်။'),
(103, 5, 'before', 'Landslides are often caused by an increase in groundwater or water saturation. Therefore, it is crucial to manage and control water sources properly.', 'မြေပြိုခြင်းအတွက် အဓိကအကြောင်းရင်းမှာ မြေအောက်ရှိရေလှံ့ကာ ရေအရေအတွက်များခြင်းဖြစ်သည်။ ထို့ကြောင့် ရေအရင်းအမြစ်များကို ထိန်းချုပ်ရန်နှင့် စနစ်တကျစီမံခန့်ခွဲမှုများ လုပ်ဆောင်ရမည်။'),
(104, 5, 'before', 'Planting trees can help reduce the likelihood of landslides. Trees help hold the soil together and reduce water saturation.', 'သစ်ပင်များကို စိုက်ပျိုးခြင်းဖြင့် မြေပြိုကျခြင်းဖြစ်နိုင်မှုကို လျှော့ချနိုင်သည်။ သစ်ပင်များသည် မြေဆီလွင်နေနိုင်ပြီး ရေပေါ်နေရန်ကူညီသည်။'),
(105, 5, 'before', 'Engaging the local community by providing early warnings about potential landslides and informing them about preventive measures can be beneficial. Collaborating with local organizations can enhance these efforts.', 'ဒေသခံများအား မြေပြိုခြင်းများကို ကြိုတင်သတိပေးခြင်းနှင့် ကာကွယ်ရေးဆိုင်ရာအဆင့်များကို သိရှိစေခြင်းဖြင့် ဒေသခံအဖွဲ့အစည်းများနှင့် ပူးပေါင်းလုပ်ဆောင်နိုင်သည်။'),
(106, 5, 'during', 'During a landslide, it’s crucial to quickly inform local residents and authorities.', 'မြေပြိုဖြစ်နေစဉ်မှာ အမြန်ဆုံးအသိပေးရန်အတွက် ဒေသခံများနှင့် အာဏာပိုင်အဖွဲ့အစည်းများကို အသိပေးချက်များ ပေးပို့ရန်လိုအပ်သည်။'),
(107, 5, 'during', 'Quickly move from landslide-affected areas to nearby safe zones. Follow the guidance provided by local organizations.', 'မြေပြိုဒဏ်သင့်ရာဒေသများမှ နီးစပ်ရာဘေးကင်းရာဒေသများသို့ အမြန်ဆုံးရွှေ့ပြောင်းပါ။ ဒေသခံအဖွဲ့အစည်းများက ဆောင်ရွက်ပေးသည့် လမ်းညွှန်ချက်များကိုလိုက်နာရန်လိုအပ်သည်။'),
(108, 5, 'during', 'Pre-determine emergency evacuation routes in your area and use these routes to evacuate quickly in an emergency.', 'သင့်ရဲ့ဒေသတွင် အရေးပေါ်ကယ်ဆယ်ရေးလမ်းကြောင်းများကို ကြိုတင်သတ်မှတ်ထားပြီး ယင်းလမ်းကြောင်းများအတိုင်း အရေးပေါ်အခြေအနေဖြစ်ပါက အမြန်ထွက်ရန် လုပ်ဆောင်ပါ။'),
(109, 5, 'during', ' Always keep an eye on alerts and updates issued by local government and meteorological offices.', 'ဒေသခံအစိုးရနှင့် မိုးလေဝသရုံးများမှ ထုတ်ပြန်သည့်သတိပေးချက်များနှင့် အခြေအနေတိုးတက်မှုများကို အမြဲတမ်းသတိပြုကြည့်ရှုပါ။'),
(110, 5, 'during', ' Encourage community members to attend training and drills on emergency rescue procedures.', 'အရေးပေါ်ကယ်ဆယ်ရေးလုပ်ထုံးလုပ်နည်းများကို စစ်ဆေးဖို့နှင့် ပညာပေးသင်တန်းများကိုတက်ရောက်ဖို့အတွက် မြို့ပြန်များကို လိုက်နာပါ။'),
(111, 5, 'during', 'Implement urgent measures such as water diversion systems to reduce the risk of flooding in landslide-prone areas.', 'မြေပြိုရာဒေသများတွင် ရေကြီးခြင်းဖြစ်နိုင်ချေကို လျော့ချရန် ရေတားတားဆိုင်များကို ထိန်းချုပ်ပေးခြင်းစသည့် အရေးပေါ်ကာကွယ်မှုများကို လုပ်ဆောင်ပါ။'),
(112, 5, 'during', 'Build strong relationships with support groups and social workers to assist locals during emergencies.', 'ဒေသခံများကို အရေးပေါ်အခြေအနေများတွင် ကူညီနိုင်ရန်အတွက် အကူအညီအဖွဲ့များ၊ လူမှုဝန်ထမ်းများနှင့် တိုးတက်တဲ့ဆက်ဆံရေးများကို ပူးပေါင်းလုပ်ဆောင်ပါ။'),
(113, 5, 'after', 'Provide rescue and medical assistance to those injured by the landslide. Call for emergency medical personnel.', 'မြေပြိုအတွက် ဒဏ်ရာရသူများကို ကယ်ဆယ်ခြင်းနှင့် ဆေးဘက်ဆိုင်ရာ အကူအညီပေးပါ။ အရေးပေါ်ဆေးဘက်ဆိုင်ရာ ဝန်ထမ်းများကို ခေါ်ပါ။'),
(114, 5, 'after', 'Evaluate and address any potential dangers or damage caused by the landslide.', 'မြေပြိုကြောင့် ဘေးအန္တရာယ်ရှိသောအရာများရှိမရှိကိုစစ်ဆေးခြင်းနှင့် အဆင့်ဆင့်ဖြေရှင်းခြင်းလုပ်ဆောင်ပါ။'),
(115, 5, 'after', 'Avoid entering dangerous areas and ensure personal safety.', 'အန္တရာယ်များသောဒေသများကို ဝင်ရောက်ရန်မပြုပါနှင့်၊ မိမိကိုယ်ကို ထိန်းသိမ်းထားပါ။'),
(116, 5, 'after', 'Maintain safety by inspecting water systems and power lines for any damages.', 'ရေဆိုးရေရှင်းတံခါးများနှင့် လျှပ်စစ်မီးများကိုစစ်ဆေးခြင်းဖြင့် သဘာဝအန္တရာယ်ကာကွယ်မှုအခြေအနေကို ထိန်းသိမ်းထားပါ။'),
(117, 5, 'after', 'Collaborate with government agencies and support organizations to repair and restore affected infrastructure.', 'နိုင်ငံရဲ့အင်အားပေးသော ကူညီပေးမှုများဖြင့် သက်ဆိုင်ရာအရင်းအမြစ်များနှင့်တစ်ပြိုင်တည်း ကူညီဆောင်ရွက်ပါ။'),
(118, 5, 'after', 'Adhere to warnings and guidelines issued by national or local disaster management organizations.', 'နိုင်ငံရဲ့အနီးကပ်ကာကွယ်ရေးအဖွဲ့အစည်းများမှ ထုတ်ပြန်သည့်သတိပေးချက်များနှင့် လမ်းညွှန်ချက်များကိုလိုက်နာပါ။'),
(119, 5, 'after', 'Implement and maintain improved processes and operations following the landslide.', 'မြေပြိုပြီးနောက် ပိုမိုကောင်းမွန်သော လုပ်ငန်းစဉ်များကို စီမံခန့်ခွဲပြီး ထိန်းသိမ်းပါ။'),
(120, 5, 'after', 'Engage in planned activities to restore and rebuild landslide-affected areas.', 'မြေပြိုဒဏ်သင့်ရာဒေသများကို ပြန်လည်ထူထောင်ရန် စီစဉ်ထားသည့်လုပ်ငန်းများကို လုပ်ဆောင်ပါ။'),
(121, 1, 'Before', '', ''),
(122, 1, 'Before', '', ''),
(125, 1, 'Before', 'An approaching cloud of debris especially at ground level, even if a funnel is not visible; A loud roar - similar to a freight train - or a strange quiet occurring within or shortly after a thunderstorm. A change in the color of the sky.', ' မိုးသက်မုန်တိုင်းနဲ့ အတူ ဖြစ်ပေါ်လာတတ်တဲ့ ဧရာမ မိုးတိမ် တောင်ကြီးတွေကနေ လေဆင်နှာမောင်း ဖြစ်ပေါ်လာပါတယ်။ အဲဒါကြောင့် တိမ်တိုက်တွေရဲ့ အပြောင်းအလဲတွေကို သေသေချာချာ စောင့်ကြည့်မယ်ဆိုရင် လေဆင်နှာမောင်း ဖြစ်ပေါ်လာမှာကို ကြိုခန့်မှန်းနိုင်တာကြောင့် ဘေးအန္တရာယ်နဲ့ ကြုံတွေ့ဖို အခွင့်အရေးလျော့ပါးစေနိုင် ပါတယ်။ လေဆင်နှာမောင်း က ကိုယ့်ရှေ့မှာ မြင်ရတဲ့အနေအထားနဲ့ တိုက်ခတ်မလာခင် အထိ ကြိုတင်ဖြစ်ပေါ်လာတဲ့ သဘာဝလက္ခဏာတွေ အများကြီး ရှိပါတယ်။'),
(130, 12, 'Before', 'An approaching cloud of debris especially at ground level, even if a funnel is not visible; A loud roar - similar to a freight train - or a strange quiet occurring within or shortly after a thunderstorm. A change in the color of the sky.', 'သဘာဝလက္ခဏာတွေ');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `email`) VALUES
(1, 'aungaung', 'aung456789', 'aung@gmail.com'),
(2, 'mghtet', 'mghtet24567', 'mghtet@gmail.com'),
(5, 'aung', '12345678', 'aungkyawtun@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `usersaved`
--

CREATE TABLE `usersaved` (
  `usersaved_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `disaster_id` int(11) NOT NULL,
  `stage` varchar(50) NOT NULL,
  `description_language` varchar(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `usersaved`
--

INSERT INTO `usersaved` (`usersaved_id`, `user_id`, `disaster_id`, `stage`, `description_language`) VALUES
(4, 1, 3, 'During', 'en'),
(5, 1, 2, 'Before', 'en'),
(7, 1, 3, 'During', 'mm');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `disasters`
--
ALTER TABLE `disasters`
  ADD PRIMARY KEY (`disaster_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`feedback_id`),
  ADD KEY `fk_fbus` (`user_id`);

--
-- Indexes for table `info`
--
ALTER TABLE `info`
  ADD PRIMARY KEY (`info_id`);

--
-- Indexes for table `techniques`
--
ALTER TABLE `techniques`
  ADD PRIMARY KEY (`technique_id`),
  ADD KEY `disaster_id` (`disaster_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `usersaved`
--
ALTER TABLE `usersaved`
  ADD PRIMARY KEY (`usersaved_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `usersaved_ibfk_3` (`disaster_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `disasters`
--
ALTER TABLE `disasters`
  MODIFY `disaster_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `info`
--
ALTER TABLE `info`
  MODIFY `info_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `techniques`
--
ALTER TABLE `techniques`
  MODIFY `technique_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=131;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `usersaved`
--
ALTER TABLE `usersaved`
  MODIFY `usersaved_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `fk_fbus` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `techniques`
--
ALTER TABLE `techniques`
  ADD CONSTRAINT `techniques_ibfk_1` FOREIGN KEY (`disaster_id`) REFERENCES `disasters` (`disaster_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `usersaved`
--
ALTER TABLE `usersaved`
  ADD CONSTRAINT `usersaved_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `usersaved_ibfk_2` FOREIGN KEY (`disaster_id`) REFERENCES `techniques` (`disaster_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `usersaved_ibfk_3` FOREIGN KEY (`disaster_id`) REFERENCES `disasters` (`disaster_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
