-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 11, 2025 at 12:29 AM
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
-- Database: `pawsitive_match_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `username`, `password`, `full_name`, `email`, `last_login`, `created_at`) VALUES
(1, 'admin1', 'adminpass123', 'Emma Johnson', 'emma.johnson@pawsitivematch.com', '2025-06-10 12:23:18', '2025-06-10 05:29:48'),
(2, 'admin2', 'adminpass456', 'Liam Smith', 'liam.smith@pawsitivematch.com', NULL, '2025-06-10 05:29:48');

-- --------------------------------------------------------

--
-- Table structure for table `adoption_applications`
--

CREATE TABLE `adoption_applications` (
  `application_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `animal_id` int(11) NOT NULL,
  `applicant_name` varchar(100) NOT NULL,
  `application_date` datetime NOT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `adoption_applications`
--

INSERT INTO `adoption_applications` (`application_id`, `user_id`, `animal_id`, `applicant_name`, `application_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'John Doe', '2025-06-10 09:00:00', 'Pending', '2025-06-10 05:29:48', '2025-06-10 05:29:48'),
(2, 2, 2, 'Jane Roe', '2025-06-10 09:30:00', 'Approved', '2025-06-10 05:29:48', '2025-06-10 06:39:17'),
(3, 1, 2, 'John Doe', '2025-06-10 12:26:22', 'Rejected', '2025-06-10 06:26:22', '2025-06-10 07:34:51');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `message_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message_text` text NOT NULL,
  `submission_date` datetime NOT NULL,
  `status` enum('New','Read','Replied','Closed') DEFAULT 'New',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`message_id`, `user_id`, `name`, `email`, `subject`, `message_text`, `submission_date`, `status`, `created_at`) VALUES
(1, 1, 'John Doe', 'john.doe@gmail.com', 'Inquiry about Buddy', 'Hi, I’m interested in adopting Buddy. Can you provide more details about his behavior with other pets?', '2025-06-10 09:15:00', 'New', '2025-06-09 23:29:48'),
(2, 2, 'Jane Roe', 'jane.roe@gmail.com', 'Volunteer Application Follow-Up', 'Hello, I submitted a volunteer application last week. Could you let me know the status?', '2025-06-10 10:00:00', 'Read', '2025-06-09 23:29:48'),
(3, 3, 'Mike Brown', 'mike.brown@gmail.com', 'Event Information', 'Can you share details about upcoming adoption events in San Francisco?', '2025-06-10 11:30:00', 'New', '2025-06-09 23:29:48');

-- --------------------------------------------------------

--
-- Table structure for table `pets`
--

CREATE TABLE `pets` (
  `pet_id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `species` enum('Dog','Cat','Other') NOT NULL DEFAULT 'Dog',
  `breed` varchar(100) NOT NULL,
  `age` int(11) NOT NULL,
  `gender` enum('Male','Female') NOT NULL,
  `size` enum('Small','Medium','Large') NOT NULL,
  `description` text DEFAULT NULL,
  `primary_image_url` varchar(500) NOT NULL,
  `secondary_image_url_1` varchar(500) DEFAULT NULL,
  `secondary_image_url_2` varchar(500) DEFAULT NULL,
  `adoption_status` enum('Available','Pending','Adopted') DEFAULT 'Available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pets`
--

INSERT INTO `pets` (`pet_id`, `name`, `species`, `breed`, `age`, `gender`, `size`, `description`, `primary_image_url`, `secondary_image_url_1`, `secondary_image_url_2`, `adoption_status`, `created_at`) VALUES
(1, 'Buddy', 'Dog', 'Golden Retriever', 2, 'Male', 'Large', 'Buddy is a friendly and energetic Golden Retriever looking for a loving home. He enjoys playing fetch and going for walks. Buddy is good with children and other dogs.', 'https://lh3.googleusercontent.com/aida-public/AB6AXuBZMqgZ8yt61jpeAXIimxuxy2gghHJFC4GLx59M6riZTdYFHAr4arGYxOiRkj3XfvvKhgYR9sRjyMY1tQ2iuYoKLffbxhVK9qSBDAt8KqkpWFa1KGECddo5yTEERLPTUn7VUL0pkhjaCwcdhmyj6eyTj2Z6JV_1EVUwjtTtlsRmJV4_RRfZcj9PaEuALUbBCdqcU4KffA4thp1toFEgvGPSHu9qsv0XJRm-3evQlNmSM3l0dWat6DycJ4M4gHqBWnht8STFD9j4j04', 'https://lh3.googleusercontent.com/aida-public/AB6AXuB-_DeIq_IfEyYiyAt5qpEZgp8drsDH3KucoG-y2lm_ituev-gTcfNb2SBiSrHgpZg4ew4aUIbAFzdFHXQYjk65IdnSnacs-1pLzdILnGSCmkf_VNDBesHyLUlWczg7q9jXNooTK1-YM2HJGn_9UHyGdom3VcKnmvgCaOeOsknQ-O5bVClZVSB2x-01NdKnCLSm8b0ZaBJml88pmO6Xy9ua5g16W_NCp0wn_6xR6V7ISzISICqe_3yo6V-FD4C7bBpqevbj-3YidFw', 'https://lh3.googleusercontent.com/aida-public/AB6AXuCjR_ambay6z3i_mWS6mQppJv-3n9zbiUaQ4u2I1m58mQyLW7tBqfbNvoKo7RkHQHesK4_JgCW_RGxZvNwCVy37L6fISD3B89wIGoCUJOmaL8ITL1e78NbqbjFTHoKZC1cI-kbQt1WZpXkCURQc9iwzQq_3BIiJE6oS91AdRDdPaVOC5aGnwOP-Dc5N7yeJbIs1W_JwP8swsyYggDp8thuBbx2IaB7w7gkekwY2wb7bPNuUvwSKt78RTYu5Kwkhkpfen_GApT6vo4Y', 'Available', '2025-06-10 04:48:08'),
(2, 'Bella', 'Dog', 'Labrador', 3, 'Female', 'Large', 'Bella is a loyal and affectionate Labrador who loves to cuddle and play. She is great with families and enjoys outdoor activities.', 'https://lh3.googleusercontent.com/aida-public/AB6AXuBNdDCUtNKP8Z9DPtif3xbfnklOeD2S_l8GbdwX9oNi6pyOA_T0K4nxkTON5gzNcOmxXE4fvidFAUZ5wK3OLf7m0iHrpJND7Jco4ttnBxNd6r-SP7ibFD8lBPqSnnHbHuYruY6mo6CpMYEX82ts0IL_47O5K2pgBs8RrdZivsxttzGA9KgH7cxuh_kk1kV6Bo6sbNIot7FiCSEdLV54GoHASew_miKnNfijVlYThis8K3pZH_LccOFWriH1jGOmrkhIF8XtO5Eh0eM', NULL, NULL, 'Available', '2025-06-10 04:48:08'),
(3, 'Max', 'Dog', 'German Shepherd', 1, 'Male', 'Large', 'Max is a friendly and energetic German Shepherd looking for a loving home. He enjoys playing fetch and going for walks. Max is good with children and other dogs.', 'https://lh3.googleusercontent.com/aida-public/AB6AXuCyU8foxW2R4cKKGif4ChLvwv6zYWIBQ7u-PufUH-pv9UoTsoAwADt_9OowPUsykhOzsYkjag4abaGaVVC3dE9wzch3LtVjFomorlYs5udSZOfuBcUSa87zPdfz4-Akcq8yV0-a877XGiSEmdKL8U1vLgRg71-yzOtAbE0J584ZdmdikkAh62ZQJStRPj5yDmpMglLqincOSIidEK70UtjNwOBl-0LF4b4IdaFrWSco_eV_pDMi2S6zahJzhLOc7_xraHPTTQwKmCs', '', NULL, 'Available', '2025-06-10 04:48:08'),
(4, 'Lucy', 'Dog', 'Poodle', 4, 'Female', 'Medium', 'Lucy is a charming Poodle with a playful personality. She is well-groomed and loves attention from her human friends.', 'https://lh3.googleusercontent.com/aida-public/AB6AXuC8AbF6_bS_gxa5LFf5WUBxvkJ3VT6zk7AJ6la09e_ZGjJ2KxKCDuS0p-ohOCQxgbSUfcc3S3427SnzabrWjPeoiyAZOd-hR_1woPFMbh4Bd0B_noBJmFVDBcO0fQQY54mpK-46lFEc0hPS2aep6jYnE5vFrrpu9jCcHILQ_X84XjqPfX8bWq4LnOzF83UkKHn4RTooUYBVPRSUAUtToQspoQetSotqT8ujDazX77_ZyUPTGRbQGFIJUgaKYooYJJh2CFjQLrFOxYs', NULL, NULL, 'Available', '2025-06-10 04:48:08'),
(5, 'Charlie', 'Dog', 'Beagle', 2, 'Male', 'Medium', 'Charlie is a curious Beagle who loves to explore. He is friendly and gets along well with other pets.', 'https://lh3.googleusercontent.com/aida-public/AB6AXuAG8zia6LuDHdKj0rfpEcAMVeHhP0bWpJ_54XsOtA2JeWF7Lozr2HR5hyCDnOod_euUYoMmYsr6suqZGsD3eDX2SzwB58LO-9iPfBzHiNs1GT4bLXWSeYgseAZfHQd6oZoP0-hfW7GHNbCcs9vZVHlZcLSHhatKxhpNnUwaNg_laFD54mdI1S3I6J6gYYVTkKnG0LkiXA1syDCNxjopxNSMfW_8MOr4Hq8U3E5Tafs1yPvDHoIkl82GtC1r0DIZ_BIApLuZ8OpzCRg', NULL, NULL, 'Available', '2025-06-10 04:48:08'),
(6, 'Daisy', 'Dog', 'Shih Tzu', 5, 'Female', 'Small', 'Daisy is a sweet Shih Tzu who enjoys cozy naps and gentle play. She is perfect for a calm household.', 'https://lh3.googleusercontent.com/aida-public/AB6AXuDxQqb5gTk-H7Nowa9klnTwdVfYXvlsPwY3XLT46OINQQrzoK8MrRLVKWRRLFVWaoBnPD0SYqRVyN6lk2JwupkiNm_pO_FgHyyJj2sjp34rUKLuh_PuC5etVZTD1eP4nGyRIc-vTnWeyPHhUFLgL6Mp1ZctSRCk5zx0p32qCvQlu9-1jnyo0skTn2kAEqMO-cTlsWgZsNnEjWZDYu23TyS2QpCZL6mon2m5cSp9_g0sC4SsPrBuzMZc2uvMCwydL6xSNc1Z8zpaUjQ', NULL, NULL, 'Available', '2025-06-10 04:48:08'),
(7, 'Cooper', 'Dog', 'Boxer', 1, 'Male', 'Large', 'Cooper is an energetic Boxer who loves to play and run. He needs an active family to keep up with him.', 'https://lh3.googleusercontent.com/aida-public/AB6AXuASkyeSTprobxxA76sBxO9dCDAzuXNcPwcC49dYESO5TxEOfPdYdaqg3gbOwi4Wnafr1voXtrpZPYDluf1W42lEBU6WccyKG5HG3sFATdAXsX2QLCWkspzk0zSkWxl1Ci52MorHLtfKNFVRiroAIGCXanaTsYnHJwlhis_RfudubnerDVi6JjPvAa9NUI6psLE-_LL9lmGtp1Pe8UJSXylm6rOhcTI_r8qJmjidII9ap0nmg5FEMfBP9exFbLreSdTGjOcf9OOxsYk', NULL, NULL, 'Available', '2025-06-10 04:48:08'),
(8, 'Sophie', 'Dog', 'Dachshund', 3, 'Female', 'Small', 'Sophie is a loving Dachshund with a big personality. She enjoys snuggling and short walks.', 'https://lh3.googleusercontent.com/aida-public/AB6AXuCbZwnekN5v18XOOy4nwhOEOU8vHyUnAmGSgI0U2OWac_CkOh2yGSf60inNoE1RXb6I3D7GbBgcE2_u5wImhiEHR-rI19dx5s4hbthdu2slKy9J4wELfSmpVZwyiTy9XpCrEdjm1mHp82N-FGNZljxlKIAX_WogzptHF3veDrJq6v8JcxhJKyNjBcdVkV1JzkKMX7pSkqwgFayMN3aRFfe9zEkDYC6mRr0jZRbieHN9sXZmq4K-600aX2T72q3xduT4uj6yPJe-RhQ', NULL, NULL, 'Available', '2025-06-10 04:48:08'),
(9, 'Rocky', 'Dog', 'Rottweiler', 2, 'Male', 'Large', 'Rocky is a strong and loyal Rottweiler who is protective yet gentle with his family.', 'https://lh3.googleusercontent.com/aida-public/AB6AXuBH1tjaEH0Mpx3R0lKPvgADfZuRYXCsK93zqxG-AwxW_ydVjHwH9NDkxJ0Kha5bPGOUEY6VHLQ4y_xlzG5ZDuh7BxRDllPCzF46abutPA2JzI9vuz1ig93ugASuEfRsvPmHx9SNcTxs1Sv9xLtJ8v8jv7fJ9tUXMHWsaWoVTyjS_-7PLGDai9JkkNRp-hYVktXh6NX_slz_32z8Cj43NhBE7sy64gAFXmZhtxbOpi7uTHmH2vCakV8DJ8db6Dx8GI09JZCkjIDLOww', NULL, NULL, 'Available', '2025-06-10 04:48:08'),
(10, 'Lola', 'Dog', 'Yorkie', 4, 'Female', 'Small', 'Lola is a spunky Yorkie who loves to be the center of attention. She is great for small spaces.', 'https://lh3.googleusercontent.com/aida-public/AB6AXuDE-T1-eR3-DdKmwApZYsSNnZowEWIfuY9zxuhLAz5Hb9GSLYZC3olEZFjTNpmw9vmRiPDEcsEDTRfiwQ0i0qrhs95xO1ZjXso_X3hpmqKpuq0h39_HgpY2oo_h9NF8BlsYjM1btPw8tRWJhEnuyRW1apdOkgiHD2xia07Qdq3DfcAc2XtnlmlAmyU_iIAMR3waogakQ_v-RUnAdb6XUO4kUzFdSnM145hfYm5T-SGYY_EQ64FTXnDBpz_XDIbEj_5D6au_lze6F2A', NULL, NULL, 'Available', '2025-06-10 04:48:08'),
(11, 'Tucker', 'Dog', 'Husky', 1, 'Male', 'Large', 'Tucker is a spirited Husky who loves outdoor adventures and needs an active lifestyle.', 'https://lh3.googleusercontent.com/aida-public/AB6AXuCwVLnESlGaqZaarVjnSoX1AMG6D7cmFa4hd6wSTQ1dfsoauZ5pjARQcupRE6w4hDY-S4M_XZTBALwCIf8s8nXUsAJ1jRqEHrN0QB7wLMaBZc-lxEXe0EFGlEQIspQzesQVusnVNhif8bHrHsf4h8zNJ0pbFt8ZFzkQ-EtSgtI2vt63S5PJr-Kq8pe6E4UpPwNpFRH87BcO2zXgLC8PPlekHe-UWTU8EMFE31_A-MZ5-hLYd-9GojIFKkVrf8CECOhQqbib4OqG6EQ', NULL, NULL, 'Available', '2025-06-10 04:48:08'),
(12, 'Sadie', 'Dog', 'Maltese', 5, 'Female', 'Small', 'Sadie is a gentle Maltese who loves to relax and be pampered. Ideal for a calm home.', 'https://lh3.googleusercontent.com/aida-public/AB6AXuBdbl0HRxiVsNAR4rsBSHpoAAlDcMXjls5i-KhSuLKw_sc6Y4uXp9-LOSf_6UJE0ut5hIl1hMuhPjbGDlNs5lSnT7iIdR9Jb7TUjD5i7Pc_-o4LSuWboi3NnOCgIJAyCC4GwVAd6wkpiJR0cMpskSndp-BxAyIrgIqmd7RdgWx83XamSIoWtjKjMNf0gm32kQ2ZJabWDWcFEd483AidlfCWeFCFaTN6Q_ncPWcB3MFPjSmuOAiBnG7MoT9bzpRVH7rzdc_vpbB5Kc8', NULL, NULL, 'Available', '2025-06-10 04:48:08'),
(13, 'Whiskers', 'Cat', 'Persian', 3, 'Male', 'Medium', 'Whiskers is a beautiful Persian cat with long, fluffy fur. He loves to lounge in sunny spots and enjoys gentle brushing. Perfect for a calm household.', 'https://images.unsplash.com/photo-1592194996308-7b43878e84a6?ixlib=rb-4.0.3&auto=format&fit=crop&w=870&q=80', 'https://images.unsplash.com/photo-1621271947568-8692202f20a6?ixlib=rb-4.0.3&auto=format&fit=crop&w=870&q=80', NULL, 'Available', '2025-06-10 07:11:08'),
(14, 'Mittens', 'Cat', 'Siamese', 2, 'Female', 'Medium', 'Mittens is an elegant Siamese cat with striking blue eyes and a vocal personality. She loves interactive play and forms strong bonds with her humans.', 'https://images.unsplash.com/photo-1568152950566-c1bf43f4ab28?q=80&w=1530&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D', '', NULL, 'Available', '2025-06-10 07:11:08'),
(15, 'Shadow', 'Cat', 'Maine Coon', 4, 'Male', 'Large', 'Shadow is a majestic Maine Coon with a gentle giant personality. He has beautiful long fur and loves to follow his humans around like a loyal companion.', 'https://images.unsplash.com/photo-1555685812-4b943f1cb0eb?ixlib=rb-4.0.3&auto=format&fit=crop&w=870&q=80', 'https://images.unsplash.com/photo-1574158622682-e40e69881006?ixlib=rb-4.0.3&auto=format&fit=crop&w=870&q=80', NULL, 'Available', '2025-06-10 07:11:08');

-- --------------------------------------------------------

--
-- Table structure for table `pet_behavioral_notes`
--

CREATE TABLE `pet_behavioral_notes` (
  `note_id` int(11) NOT NULL,
  `pet_id` int(11) NOT NULL,
  `note` text NOT NULL,
  `recorded_date` date NOT NULL,
  `recorded_by` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pet_behavioral_notes`
--

INSERT INTO `pet_behavioral_notes` (`note_id`, `pet_id`, `note`, `recorded_date`, `recorded_by`) VALUES
(1, 1, 'Buddy is very social and enjoys playing with other dogs. He responds well to basic commands.', '2025-05-01', 'Dr. Emily Davis'),
(2, 2, 'Bella is calm around humans but may bark at loud noises.', '2024-12-01', 'Dr. Jane Lee'),
(3, 3, 'Max loves to play fetch and is highly trainable.', '2023-06-01', 'Dr. Sophia Carter'),
(4, 4, 'Lucy is playful but can be shy around new people initially.', '2024-09-01', 'Dr. Michael Chen'),
(5, 5, 'Charlie is curious and loves to explore new environments.', '2025-02-15', 'Dr. Sarah Patel'),
(6, 6, 'Daisy is calm and prefers quiet environments.', '2025-01-10', 'Dr. James Lee'),
(7, 7, 'Cooper is energetic and needs regular exercise.', '2025-03-20', 'Dr. Emily Davis'),
(8, 8, 'Sophie is affectionate and enjoys being petted.', '2024-10-15', 'Dr. Sarah Patel'),
(9, 9, 'Rocky is loyal and protective of his toys.', '2025-01-05', 'Dr. Michael Chen'),
(10, 10, 'Lola is spunky and loves attention from everyone.', '2024-11-01', 'Dr. James Lee'),
(11, 11, 'Tucker is adventurous and enjoys outdoor activities.', '2025-04-10', 'Dr. Sophia Carter'),
(12, 12, 'Sadie is gentle and loves to relax in cozy spots.', '2024-09-20', 'Dr. Emily Davis'),
(13, 13, 'Whiskers is calm and enjoys lounging in sunny spots.', '2025-01-15', 'Dr. Sarah Patel'),
(14, 14, 'Mittens is vocal and loves interactive playtime.', '2025-02-05', 'Dr. James Lee'),
(15, 15, 'Shadow is a gentle giant and follows his humans closely.', '2024-12-10', 'Dr. Michael Chen');

-- --------------------------------------------------------

--
-- Table structure for table `pet_foster_reviews`
--

CREATE TABLE `pet_foster_reviews` (
  `review_id` int(11) NOT NULL,
  `pet_id` int(11) NOT NULL,
  `review` text NOT NULL,
  `review_date` date NOT NULL,
  `reviewer_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pet_foster_reviews`
--

INSERT INTO `pet_foster_reviews` (`review_id`, `pet_id`, `review`, `review_date`, `reviewer_name`) VALUES
(1, 1, 'Buddy was a joy to foster. He’s great with kids and other dogs!', '2025-05-05', 'Anna Thompson'),
(2, 2, 'Bella is a sweetheart, loves cuddling, and is sensitive to loud sounds.', '2024-12-10', 'Mark Wilson'),
(3, 3, 'Max is full of energy and needs an active home.', '2023-06-10', 'Lisa Green'),
(4, 4, 'Lucy warmed up after a few days and became very playful.', '2024-09-10', 'Tom Harris'),
(5, 5, 'Charlie is a curious dog who loves sniffing around.', '2025-02-20', 'Sarah Brown'),
(6, 6, 'Daisy is perfect for a calm household, very gentle.', '2025-01-15', 'Emily Clark'),
(7, 7, 'Cooper needs space to run; he’s friendly and Thurs!', '2025-03-25', 'James Lee'),
(8, 8, 'Sophie is a loving dog who enjoys lap time.', '2024-10-20', 'Rachel Patel'),
(9, 9, 'Rocky is strong but gentle with familiar people.', '2025-01-10', 'David Chen'),
(10, 10, 'Lola is a little star, always seeking attention.', '2024-11-10', 'Karen White'),
(11, 11, 'Tucker loves hikes and outdoor adventures.', '2025-04-15', 'Mike Brown'),
(12, 12, 'Sadie is a calm and low-maintenance companion.', '2024-09-25', 'Laura Davis'),
(13, 13, 'Whiskers is a relaxed cat who loves sunny spots.', '2025-01-20', 'Claire Smith'),
(14, 14, 'Mittens is playful and bonds quickly with people.', '2025-02-10', 'Sophie Turner'),
(15, 15, 'Shadow is a loyal cat who follows you everywhere.', '2024-12-15', 'George Wilson');

-- --------------------------------------------------------

--
-- Table structure for table `pet_health_info`
--

CREATE TABLE `pet_health_info` (
  `info_id` int(11) NOT NULL,
  `pet_id` int(11) NOT NULL,
  `allergy_info` text DEFAULT NULL,
  `medication_info` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pet_health_info`
--

INSERT INTO `pet_health_info` (`info_id`, `pet_id`, `allergy_info`, `medication_info`) VALUES
(1, 3, 'No known allergies.', 'No current medications.'),
(2, 1, 'Allergic to chicken.', 'Flea prevention monthly.'),
(3, 2, 'No known allergies.', 'None.'),
(4, 6, 'Sensitive to dust.', 'Antihistamine as needed.'),
(5, 4, 'No known allergies.', 'None.'),
(6, 5, 'Allergic to certain grasses.', 'Antihistamine during spring.'),
(7, 7, 'No known allergies.', 'Flea prevention monthly.'),
(8, 8, 'Sensitive to pollen.', 'None required.'),
(9, 9, 'No known allergies.', 'None.'),
(10, 10, 'Allergic to beef.', 'Flea prevention monthly.'),
(11, 11, 'No known allergies.', 'None.'),
(12, 12, 'Sensitive to dust mites.', 'Antihistamine as needed.'),
(13, 13, 'No known allergies.', 'None.'),
(14, 14, 'Allergic to fish-based food.', 'None.'),
(15, 15, 'No known allergies.', 'Flea prevention monthly.'),
(16, 4, 'No known allergies.', 'None.'),
(17, 5, 'Allergic to certain grasses.', 'Antihistamine during spring.'),
(18, 7, 'No known allergies.', 'Flea prevention monthly.'),
(19, 8, 'Sensitive to pollen.', 'None required.'),
(20, 9, 'No known allergies.', 'None.'),
(21, 10, 'Allergic to beef.', 'Flea prevention monthly.'),
(22, 11, 'No known allergies.', 'None.'),
(23, 12, 'Sensitive to dust mites.', 'Antihistamine as needed.'),
(24, 13, 'No known allergies.', 'None.'),
(25, 14, 'Allergic to fish-based food.', 'None.'),
(26, 15, 'No known allergies.', 'Flea prevention monthly.');

-- --------------------------------------------------------

--
-- Table structure for table `pet_medical_history`
--

CREATE TABLE `pet_medical_history` (
  `record_id` int(11) NOT NULL,
  `pet_id` int(11) NOT NULL,
  `vaccine_name` varchar(50) NOT NULL,
  `administration_date` date NOT NULL,
  `administered_by` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pet_medical_history`
--

INSERT INTO `pet_medical_history` (`record_id`, `pet_id`, `vaccine_name`, `administration_date`, `administered_by`) VALUES
(1, 3, 'Rabies', '2023-05-15', 'Dr. Sophia Carter'),
(2, 3, 'Distemper', '2023-05-15', 'Dr. Sophia Carter'),
(3, 3, 'Parvovirus', '2023-05-15', 'Dr. Sophia Carter'),
(4, 1, 'Rabies', '2025-01-10', 'Dr. Emily Davis'),
(5, 1, 'Bordetella', '2025-01-10', 'Dr. Emily Davis'),
(6, 2, 'Rabies', '2024-12-15', 'Dr. James Lee'),
(7, 6, 'Distemper', '2025-02-01', 'Dr. Sophia Carter'),
(8, 4, 'Rabies', '2024-10-01', 'Dr. Michael Chen'),
(9, 4, 'Distemper', '2024-10-01', 'Dr. Michael Chen'),
(10, 5, 'Rabies', '2025-03-15', 'Dr. Emily Davis'),
(11, 5, 'Bordetella', '2025-03-15', ''),
(12, 8, 'Rabies', '2024-11-20', 'Dr. Sarah Patel'),
(13, 8, 'Distemper', '2024-11-20', 'Dr. Sarah Patel'),
(14, 9, 'Rabies', '2025-01-05', 'Dr. James Lee'),
(15, 9, 'Parvovirus', '2025-01-05', 'Dr. James Lee'),
(16, 10, 'Rabies', '2024-08-10', 'Dr. Michael Chen'),
(17, 10, 'Distemper', '2024-08-10', 'Dr. Michael Chen'),
(18, 11, 'Rabies', '2025-04-01', 'Dr. Sophia Carter'),
(19, 11, 'Bordetella', '2025-04-01', ''),
(20, 12, 'Rabies', '2024-09-15', 'Dr. Emily Davis'),
(21, 12, 'Distemper', '2024-09-15', 'Dr. Emily Davis'),
(22, 13, 'FVRCP', '2025-01-20', 'Dr. Sarah Patel'),
(23, 13, 'Rabies', '2025-01-20', 'Dr. Sarah Patel'),
(24, 14, 'FVRCP', '2025-02-10', 'Dr. James Lee'),
(25, 14, 'Rabies', '2025-02-10', 'Dr. James Lee'),
(26, 15, 'FVRCP', '2024-12-01', 'Dr. Michael Chen'),
(27, 15, 'Rabies', '2024-12-01', 'Dr. Michael Chen');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `registration_date` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password`, `full_name`, `registration_date`, `created_at`) VALUES
(1, 'johndoe', 'john.doe@gmail.com', 'userpass123', 'John Doe', '2025-06-10 08:00:00', '2025-06-10 05:29:48'),
(2, 'janeroe', 'jane.roe@gmail.com', 'userpass456', 'Jane Roe', '2025-06-10 08:15:00', '2025-06-10 05:29:48'),
(3, 'Mike Brown', 'mike.brown@gmail.com', 'userpass789', 'Mike Brown', '2025-06-10 08:30:00', '2025-06-10 05:29:48');

-- --------------------------------------------------------

--
-- Table structure for table `volunteer_applications`
--

CREATE TABLE `volunteer_applications` (
  `application_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `applicant_name` varchar(100) NOT NULL,
  `application_date` datetime NOT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `volunteer_applications`
--

INSERT INTO `volunteer_applications` (`application_id`, `user_id`, `role_id`, `applicant_name`, `application_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'John Doe', '2025-06-10 10:00:00', 'Pending', '2025-06-10 05:29:48', '2025-06-10 05:29:48'),
(2, 3, 3, 'Mike Brown', '2025-06-10 10:30:00', 'Approved', '2025-06-10 05:29:48', '2025-06-10 22:20:47');

-- --------------------------------------------------------

--
-- Table structure for table `volunteer_roles`
--

CREATE TABLE `volunteer_roles` (
  `role_id` int(11) NOT NULL,
  `role_name` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `volunteer_roles`
--

INSERT INTO `volunteer_roles` (`role_id`, `role_name`, `description`, `created_at`) VALUES
(1, 'Animal Care', 'Assist with feeding, grooming, and exercising animals.', '2025-06-10 05:22:15'),
(2, 'Event Coordinator', 'Plan and manage adoption events and fundraisers.', '2025-06-10 05:22:15'),
(3, 'Transporter', 'Transport animals to vet appointments or adoption events.', '2025-06-10 05:22:15');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `adoption_applications`
--
ALTER TABLE `adoption_applications`
  ADD PRIMARY KEY (`application_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `fk_adoption_pet` (`animal_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`message_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `pets`
--
ALTER TABLE `pets`
  ADD PRIMARY KEY (`pet_id`);

--
-- Indexes for table `pet_behavioral_notes`
--
ALTER TABLE `pet_behavioral_notes`
  ADD PRIMARY KEY (`note_id`),
  ADD KEY `pet_id` (`pet_id`);

--
-- Indexes for table `pet_foster_reviews`
--
ALTER TABLE `pet_foster_reviews`
  ADD PRIMARY KEY (`review_id`),
  ADD KEY `pet_id` (`pet_id`);

--
-- Indexes for table `pet_health_info`
--
ALTER TABLE `pet_health_info`
  ADD PRIMARY KEY (`info_id`),
  ADD KEY `pet_id` (`pet_id`);

--
-- Indexes for table `pet_medical_history`
--
ALTER TABLE `pet_medical_history`
  ADD PRIMARY KEY (`record_id`),
  ADD KEY `pet_id` (`pet_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `volunteer_applications`
--
ALTER TABLE `volunteer_applications`
  ADD PRIMARY KEY (`application_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `role_id` (`role_id`);

--
-- Indexes for table `volunteer_roles`
--
ALTER TABLE `volunteer_roles`
  ADD PRIMARY KEY (`role_id`),
  ADD UNIQUE KEY `role_name` (`role_name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `adoption_applications`
--
ALTER TABLE `adoption_applications`
  MODIFY `application_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pets`
--
ALTER TABLE `pets`
  MODIFY `pet_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `pet_behavioral_notes`
--
ALTER TABLE `pet_behavioral_notes`
  MODIFY `note_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `pet_foster_reviews`
--
ALTER TABLE `pet_foster_reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `pet_health_info`
--
ALTER TABLE `pet_health_info`
  MODIFY `info_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `pet_medical_history`
--
ALTER TABLE `pet_medical_history`
  MODIFY `record_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `volunteer_applications`
--
ALTER TABLE `volunteer_applications`
  MODIFY `application_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `volunteer_roles`
--
ALTER TABLE `volunteer_roles`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `adoption_applications`
--
ALTER TABLE `adoption_applications`
  ADD CONSTRAINT `adoption_applications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_adoption_pet` FOREIGN KEY (`animal_id`) REFERENCES `pets` (`pet_id`) ON DELETE CASCADE;

--
-- Constraints for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD CONSTRAINT `contact_messages_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `pet_behavioral_notes`
--
ALTER TABLE `pet_behavioral_notes`
  ADD CONSTRAINT `pet_behavioral_notes_ibfk_1` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`pet_id`) ON DELETE CASCADE;

--
-- Constraints for table `pet_foster_reviews`
--
ALTER TABLE `pet_foster_reviews`
  ADD CONSTRAINT `pet_foster_reviews_ibfk_1` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`pet_id`) ON DELETE CASCADE;

--
-- Constraints for table `pet_health_info`
--
ALTER TABLE `pet_health_info`
  ADD CONSTRAINT `pet_health_info_ibfk_1` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`pet_id`) ON DELETE CASCADE;

--
-- Constraints for table `pet_medical_history`
--
ALTER TABLE `pet_medical_history`
  ADD CONSTRAINT `pet_medical_history_ibfk_1` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`pet_id`) ON DELETE CASCADE;

--
-- Constraints for table `volunteer_applications`
--
ALTER TABLE `volunteer_applications`
  ADD CONSTRAINT `volunteer_applications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `volunteer_applications_ibfk_2` FOREIGN KEY (`role_id`) REFERENCES `volunteer_roles` (`role_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
