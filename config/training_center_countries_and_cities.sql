-- Training Center: Countries and selected major cities
-- Countries: ISO 3166-1 alpha-2 entries (249 countries/territories).
-- Cities: available national capitals plus selected major cities.
-- Re-runnable: updates matching country codes and country/city names.
-- Review country/city spellings before production use.
SET NAMES utf8mb4;

INSERT INTO countries
    (country_name, country_name_ar, country_code, phone_code, is_active)
VALUES
    ('Andorra', 'أندورا', 'AD', NULL, 1),
    ('United Arab Emirates', 'الإمارات العربية المتحدة', 'AE', '+971', 1),
    ('Afghanistan', 'أفغانستان', 'AF', '+93', 1),
    ('Antigua and Barbuda', 'أنتيغوا وبربودا', 'AG', '+1268', 1),
    ('Anguilla', 'أنغويلا', 'AI', '+1264', 1),
    ('Albania', 'ألبانيا', 'AL', '+355', 1),
    ('Armenia', 'أرمينيا', 'AM', '+374', 1),
    ('Angola', 'أنغولا', 'AO', '+244', 1),
    ('Antarctica', 'أنتاركتيكا', 'AQ', NULL, 1),
    ('Argentina', 'الأرجنتين', 'AR', '+54', 1),
    ('American Samoa', 'ساموا الأمريكية', 'AS', '+1684', 1),
    ('Austria', 'النمسا', 'AT', '+43', 1),
    ('Australia', 'أستراليا', 'AU', '+61', 1),
    ('Aruba', 'أروبا', 'AW', '+297', 1),
    ('Åland Islands', 'جزر آلاند', 'AX', NULL, 1),
    ('Azerbaijan', 'أذربيجان', 'AZ', '+994', 1),
    ('Bosnia and Herzegovina', 'البوسنة والهرسك', 'BA', '+387', 1),
    ('Barbados', 'بربادوس', 'BB', '+1246', 1),
    ('Bangladesh', 'بنغلاديش', 'BD', '+880', 1),
    ('Belgium', 'بلجيكا', 'BE', '+32', 1),
    ('Burkina Faso', 'بوركينا فاسو', 'BF', '+226', 1),
    ('Bulgaria', 'بلغاريا', 'BG', '+359', 1),
    ('Bahrain', 'البحرين', 'BH', '+973', 1),
    ('Burundi', 'بوروندي', 'BI', '+257', 1),
    ('Benin', 'بنين', 'BJ', '+229', 1),
    ('Saint Barthélemy', 'سان بارتليمي', 'BL', NULL, 1),
    ('Bermuda', 'برمودا', 'BM', '+1441', 1),
    ('Brunei Darussalam', 'بروناي', 'BN', '+673', 1),
    ('Bolivia', 'بوليفيا', 'BO', '+591', 1),
    ('Bonaire, Sint Eustatius and Saba', 'هولندا الكاريبية', 'BQ', NULL, 1),
    ('Brazil', 'البرازيل', 'BR', '+55', 1),
    ('Bahamas', 'جزر البهاما', 'BS', '+1242', 1),
    ('Bhutan', 'بوتان', 'BT', '+975', 1),
    ('Bouvet Island', 'جزيرة بوفيه', 'BV', NULL, 1),
    ('Botswana', 'بوتسوانا', 'BW', '+267', 1),
    ('Belarus', 'بيلاروس', 'BY', '+375', 1),
    ('Belize', 'بليز', 'BZ', '+501', 1),
    ('Canada', 'كندا', 'CA', '+1', 1),
    ('Cocos (Keeling) Islands', 'جزر كوكوس (كيلينغ)', 'CC', '+61', 1),
    ('Congo, The Democratic Republic of the', 'الكونغو - كينشاسا', 'CD', '+243', 1),
    ('Central African Republic', 'جمهورية أفريقيا الوسطى', 'CF', '+236', 1),
    ('Congo', 'الكونغو - برازافيل', 'CG', '+242', 1),
    ('Switzerland', 'سويسرا', 'CH', '+41', 1),
    ('Côte d''Ivoire', 'ساحل العاج', 'CI', '+225', 1),
    ('Cook Islands', 'جزر كوك', 'CK', '+682', 1),
    ('Chile', 'تشيلي', 'CL', '+56', 1),
    ('Cameroon', 'الكاميرون', 'CM', '+237', 1),
    ('China', 'الصين', 'CN', '+86', 1),
    ('Colombia', 'كولومبيا', 'CO', '+57', 1),
    ('Costa Rica', 'كوستاريكا', 'CR', '+506', 1),
    ('Cuba', 'كوبا', 'CU', '+53', 1),
    ('Cabo Verde', 'الرأس الأخضر', 'CV', '+238', 1),
    ('Curaçao', 'كوراساو', 'CW', NULL, 1),
    ('Christmas Island', 'جزيرة كريسماس', 'CX', '+61', 1),
    ('Cyprus', 'قبرص', 'CY', '+357', 1),
    ('Czechia', 'التشيك', 'CZ', '+420', 1),
    ('Germany', 'ألمانيا', 'DE', '+49', 1),
    ('Djibouti', 'جيبوتي', 'DJ', '+253', 1),
    ('Denmark', 'الدانمرك', 'DK', '+45', 1),
    ('Dominica', 'دومينيكا', 'DM', '+1767', 1),
    ('Dominican Republic', 'جمهورية الدومينيكان', 'DO', '+1809', 1),
    ('Algeria', 'الجزائر', 'DZ', '+213', 1),
    ('Ecuador', 'الإكوادور', 'EC', '+593', 1),
    ('Estonia', 'إستونيا', 'EE', '+372', 1),
    ('Egypt', 'مصر', 'EG', '+20', 1),
    ('Western Sahara', 'الصحراء الغربية', 'EH', '+212', 1),
    ('Eritrea', 'إريتريا', 'ER', '+291', 1),
    ('Spain', 'إسبانيا', 'ES', '+34', 1),
    ('Ethiopia', 'إثيوبيا', 'ET', '+251', 1),
    ('Finland', 'فنلندا', 'FI', '+358', 1),
    ('Fiji', 'فيجي', 'FJ', '+679', 1),
    ('Falkland Islands (Malvinas)', 'جزر فوكلاند', 'FK', '+500', 1),
    ('Micronesia, Federated States of', 'ميكرونيزيا', 'FM', '+691', 1),
    ('Faroe Islands', 'جزر فارو', 'FO', '+298', 1),
    ('France', 'فرنسا', 'FR', '+33', 1),
    ('Gabon', 'الغابون', 'GA', '+241', 1),
    ('United Kingdom', 'المملكة المتحدة', 'GB', NULL, 1),
    ('Grenada', 'غرينادا', 'GD', '+1473', 1),
    ('Georgia', 'جورجيا', 'GE', '+995', 1),
    ('French Guiana', 'غويانا الفرنسية', 'GF', '+594', 1),
    ('Guernsey', 'غيرنزي', 'GG', '+44', 1),
    ('Ghana', 'غانا', 'GH', '+233', 1),
    ('Gibraltar', 'جبل طارق', 'GI', '+350', 1),
    ('Greenland', 'غرينلاند', 'GL', '+299', 1),
    ('Gambia', 'غامبيا', 'GM', '+220', 1),
    ('Guinea', 'غينيا', 'GN', '+224', 1),
    ('Guadeloupe', 'غوادلوب', 'GP', '+590', 1),
    ('Equatorial Guinea', 'غينيا الاستوائية', 'GQ', '+240', 1),
    ('Greece', 'اليونان', 'GR', '+30', 1),
    ('South Georgia and the South Sandwich Islands', 'جورجيا الجنوبية وجزر ساندويتش الجنوبية', 'GS', '+500', 1),
    ('Guatemala', 'غواتيمالا', 'GT', '+502', 1),
    ('Guam', 'غوام', 'GU', '+1671', 1),
    ('Guinea-Bissau', 'غينيا بيساو', 'GW', '+245', 1),
    ('Guyana', 'غيانا', 'GY', '+592', 1),
    ('Hong Kong', 'هونغ كونغ الصينية (منطقة إدارية خاصة)', 'HK', '+852', 1),
    ('Heard Island and McDonald Islands', 'جزيرة هيرد وجزر ماكدونالد', 'HM', NULL, 1),
    ('Honduras', 'هندوراس', 'HN', '+504', 1),
    ('Croatia', 'كرواتيا', 'HR', '+385', 1),
    ('Haiti', 'هايتي', 'HT', '+509', 1),
    ('Hungary', 'هنغاريا', 'HU', NULL, 1),
    ('Indonesia', 'إندونيسيا', 'ID', '+62', 1),
    ('Ireland', 'أيرلندا', 'IE', '+353', 1),
    ('Israel', 'إسرائيل', 'IL', '+972', 1),
    ('Isle of Man', 'جزيرة مان', 'IM', '+44', 1),
    ('India', 'الهند', 'IN', '+91', 1),
    ('British Indian Ocean Territory', 'الإقليم البريطاني في المحيط الهندي', 'IO', '+246', 1),
    ('Iraq', 'العراق', 'IQ', '+964', 1),
    ('Iran', 'إيران', 'IR', '+98', 1),
    ('Iceland', 'آيسلندا', 'IS', '+354', 1),
    ('Italy', 'إيطاليا', 'IT', '+39', 1),
    ('Jersey', 'جيرسي', 'JE', '+44', 1),
    ('Jamaica', 'جامايكا', 'JM', '+1876', 1),
    ('Jordan', 'الأردن', 'JO', '+962', 1),
    ('Japan', 'اليابان', 'JP', '+81', 1),
    ('Kenya', 'كينيا', 'KE', '+254', 1),
    ('Kyrgyzstan', 'قيرغيزستان', 'KG', '+996', 1),
    ('Cambodia', 'كمبوديا', 'KH', '+855', 1),
    ('Kiribati', 'كيريباتي', 'KI', '+686', 1),
    ('Comoros', 'جزر القمر', 'KM', '+269', 1),
    ('Saint Kitts and Nevis', 'سانت كيتس ونيفيس', 'KN', '+1869', 1),
    ('North Korea', 'كوريا الشمالية', 'KP', '+850', 1),
    ('South Korea', 'كوريا الجنوبية', 'KR', '+82', 1),
    ('Kuwait', 'الكويت', 'KW', '+965', 1),
    ('Cayman Islands', 'جزر كايمان', 'KY', '+1345', 1),
    ('Kazakhstan', 'كازاخستان', 'KZ', '+76', 1),
    ('Laos', 'لاوس', 'LA', '+856', 1),
    ('Lebanon', 'لبنان', 'LB', '+961', 1),
    ('Saint Lucia', 'سانت لوسيا', 'LC', '+1758', 1),
    ('Liechtenstein', 'ليختنشتاين', 'LI', '+423', 1),
    ('Sri Lanka', 'سريلانكا', 'LK', '+94', 1),
    ('Liberia', 'ليبيريا', 'LR', '+231', 1),
    ('Lesotho', 'ليسوتو', 'LS', '+266', 1),
    ('Lithuania', 'ليتوانيا', 'LT', '+370', 1),
    ('Luxembourg', 'لوكسمبورغ', 'LU', '+352', 1),
    ('Latvia', 'لاتفيا', 'LV', '+371', 1),
    ('Libya', 'ليبيا', 'LY', '+218', 1),
    ('Morocco', 'المغرب', 'MA', '+212', 1),
    ('Monaco', 'موناكو', 'MC', '+377', 1),
    ('Moldova', 'مولدوفا', 'MD', '+373', 1),
    ('Montenegro', 'الجبل الأسود', 'ME', NULL, 1),
    ('Saint Martin (French part)', 'سان مارتن', 'MF', NULL, 1),
    ('Madagascar', 'مدغشقر', 'MG', '+261', 1),
    ('Marshall Islands', 'جزر مارشال', 'MH', '+692', 1),
    ('North Macedonia', 'مقدونيا الشمالية', 'MK', '+389', 1),
    ('Mali', 'مالي', 'ML', '+223', 1),
    ('Myanmar', 'ميانمار (بورما)', 'MM', NULL, 1),
    ('Mongolia', 'منغوليا', 'MN', '+976', 1),
    ('Macao', 'منطقة ماكاو الإدارية الخاصة', 'MO', '+853', 1),
    ('Northern Mariana Islands', 'جزر ماريانا الشمالية', 'MP', '+1670', 1),
    ('Martinique', 'جزر المارتينيك', 'MQ', '+596', 1),
    ('Mauritania', 'موريتانيا', 'MR', '+222', 1),
    ('Montserrat', 'مونتسرات', 'MS', '+1664', 1),
    ('Malta', 'مالطا', 'MT', '+356', 1),
    ('Mauritius', 'موريشيوس', 'MU', '+230', 1),
    ('Maldives', 'جزر المالديف', 'MV', '+960', 1),
    ('Malawi', 'ملاوي', 'MW', '+265', 1),
    ('Mexico', 'المكسيك', 'MX', '+52', 1),
    ('Malaysia', 'ماليزيا', 'MY', '+60', 1),
    ('Mozambique', 'موزمبيق', 'MZ', '+258', 1),
    ('Namibia', 'ناميبيا', 'NA', '+264', 1),
    ('New Caledonia', 'كاليدونيا الجديدة', 'NC', '+687', 1),
    ('Niger', 'النيجر', 'NE', '+227', 1),
    ('Norfolk Island', 'جزيرة نورفولك', 'NF', '+672', 1),
    ('Nigeria', 'نيجيريا', 'NG', '+234', 1),
    ('Nicaragua', 'نيكاراغوا', 'NI', '+505', 1),
    ('Netherlands', 'هولندا', 'NL', '+31', 1),
    ('Norway', 'النرويج', 'NO', '+47', 1),
    ('Nepal', 'نيبال', 'NP', '+977', 1),
    ('Nauru', 'ناورو', 'NR', '+674', 1),
    ('Niue', 'نيوي', 'NU', '+683', 1),
    ('New Zealand', 'نيوزيلندا', 'NZ', '+64', 1),
    ('Oman', 'عُمان', 'OM', '+968', 1),
    ('Panama', 'بنما', 'PA', '+507', 1),
    ('Peru', 'بيرو', 'PE', '+51', 1),
    ('French Polynesia', 'بولينيزيا الفرنسية', 'PF', '+689', 1),
    ('Papua New Guinea', 'بابوا غينيا الجديدة', 'PG', '+675', 1),
    ('Philippines', 'الفلبين', 'PH', '+63', 1),
    ('Pakistan', 'باكستان', 'PK', '+92', 1),
    ('Poland', 'بولندا', 'PL', '+48', 1),
    ('Saint Pierre and Miquelon', 'سان بيير ومكويلون', 'PM', '+508', 1),
    ('Pitcairn', 'جزر بيتكيرن', 'PN', '+64', 1),
    ('Puerto Rico', 'بورتوريكو', 'PR', '+1787', 1),
    ('Palestine, State of', 'الأراضي الفلسطينية', 'PS', NULL, 1),
    ('Portugal', 'البرتغال', 'PT', '+351', 1),
    ('Palau', 'بالاو', 'PW', '+680', 1),
    ('Paraguay', 'باراغواي', 'PY', '+595', 1),
    ('Qatar', 'قطر', 'QA', '+974', 1),
    ('Réunion', 'روينيون', 'RE', '+262', 1),
    ('Romania', 'رومانيا', 'RO', '+40', 1),
    ('Serbia', 'صربيا', 'RS', '+381', 1),
    ('Russian Federation', 'روسيا', 'RU', '+7', 1),
    ('Rwanda', 'رواندا', 'RW', '+250', 1),
    ('Saudi Arabia', 'المملكة العربية السعودية', 'SA', '+966', 1),
    ('Solomon Islands', 'جزر سليمان', 'SB', '+677', 1),
    ('Seychelles', 'سيشل', 'SC', '+248', 1),
    ('Sudan', 'السودان', 'SD', '+249', 1),
    ('Sweden', 'السويد', 'SE', '+46', 1),
    ('Singapore', 'سنغافورة', 'SG', '+65', 1),
    ('Saint Helena, Ascension and Tristan da Cunha', 'سانت هيلينا', 'SH', '+290', 1),
    ('Slovenia', 'سلوفينيا', 'SI', '+386', 1),
    ('Svalbard and Jan Mayen', 'سفالبارد وجان ماين', 'SJ', '+4779', 1),
    ('Slovakia', 'سلوفاكيا', 'SK', '+421', 1),
    ('Sierra Leone', 'سيراليون', 'SL', '+232', 1),
    ('San Marino', 'سان مارينو', 'SM', '+378', 1),
    ('Senegal', 'السنغال', 'SN', '+221', 1),
    ('Somalia', 'الصومال', 'SO', '+252', 1),
    ('Suriname', 'سورينام', 'SR', '+597', 1),
    ('South Sudan', 'جنوب السودان', 'SS', '+211', 1),
    ('Sao Tome and Principe', 'ساو تومي وبرينسيبي', 'ST', '+239', 1),
    ('El Salvador', 'السلفادور', 'SV', '+503', 1),
    ('Sint Maarten (Dutch part)', 'سانت مارتن', 'SX', NULL, 1),
    ('Syria', 'سوريا', 'SY', '+963', 1),
    ('Eswatini', 'إسواتيني', 'SZ', '+268', 1),
    ('Turks and Caicos Islands', 'جزر توركس وكايكوس', 'TC', NULL, 1),
    ('Chad', 'تشاد', 'TD', '+235', 1),
    ('French Southern Territories', 'الأقاليم الجنوبية الفرنسية', 'TF', NULL, 1),
    ('Togo', 'توغو', 'TG', '+228', 1),
    ('Thailand', 'تايلاند', 'TH', '+66', 1),
    ('Tajikistan', 'طاجيكستان', 'TJ', '+992', 1),
    ('Tokelau', 'توكيلاو', 'TK', '+690', 1),
    ('Timor-Leste', 'تيمور - ليشتي', 'TL', '+670', 1),
    ('Turkmenistan', 'تركمانستان', 'TM', '+993', 1),
    ('Tunisia', 'تونس', 'TN', '+216', 1),
    ('Tonga', 'تونغا', 'TO', '+676', 1),
    ('Türkiye', 'تركيا', 'TR', '+90', 1),
    ('Trinidad and Tobago', 'ترينيداد وتوباغو', 'TT', '+1868', 1),
    ('Tuvalu', 'توفالو', 'TV', '+688', 1),
    ('Taiwan', 'تايوان', 'TW', '+886', 1),
    ('Tanzania', 'تنزانيا', 'TZ', '+255', 1),
    ('Ukraine', 'أوكرانيا', 'UA', '+380', 1),
    ('Uganda', 'أوغندا', 'UG', '+256', 1),
    ('United States Minor Outlying Islands', 'جزر الولايات المتحدة النائية', 'UM', NULL, 1),
    ('United States', 'الولايات المتحدة', 'US', '+1', 1),
    ('Uruguay', 'أورغواي', 'UY', '+598', 1),
    ('Uzbekistan', 'أوزبكستان', 'UZ', '+998', 1),
    ('Holy See (Vatican City State)', 'الفاتيكان', 'VA', NULL, 1),
    ('Saint Vincent and the Grenadines', 'سانت فنسنت وجزر غرينادين', 'VC', '+1784', 1),
    ('Venezuela', 'فنزويلا', 'VE', '+58', 1),
    ('Virgin Islands, British', 'جزر فيرجن البريطانية', 'VG', NULL, 1),
    ('Virgin Islands, U.S.', 'جزر فيرجن الأمريكية', 'VI', NULL, 1),
    ('Vietnam', 'فيتنام', 'VN', '+84', 1),
    ('Vanuatu', 'فانواتو', 'VU', '+678', 1),
    ('Wallis and Futuna', 'جزر والس وفوتونا', 'WF', '+681', 1),
    ('Samoa', 'ساموا', 'WS', '+685', 1),
    ('Yemen', 'اليمن', 'YE', '+967', 1),
    ('Mayotte', 'مايوت', 'YT', '+262', 1),
    ('South Africa', 'جنوب أفريقيا', 'ZA', '+27', 1),
    ('Zambia', 'زامبيا', 'ZM', '+260', 1),
    ('Zimbabwe', 'زيمبابوي', 'ZW', '+263', 1)
ON DUPLICATE KEY UPDATE
    country_name = VALUES(country_name),
    country_name_ar = VALUES(country_name_ar),
    phone_code = VALUES(phone_code),
    is_active = 1;

INSERT INTO cities (country_id, city_name, city_name_ar, is_active)
SELECT c.country_id, x.city_name, x.city_name_ar, 1
FROM countries c
INNER JOIN (
    SELECT 'AE' AS country_code, 'Abu Dhabi' AS city_name, 'أبوظبي' AS city_name_ar UNION ALL
    SELECT 'AE' AS country_code, 'Ajman' AS city_name, 'عجمان' AS city_name_ar UNION ALL
    SELECT 'AE' AS country_code, 'Al Ain' AS city_name, 'العين' AS city_name_ar UNION ALL
    SELECT 'AE' AS country_code, 'Dubai' AS city_name, 'دبي' AS city_name_ar UNION ALL
    SELECT 'AE' AS country_code, 'Fujairah' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'AE' AS country_code, 'Ras Al Khaimah' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'AE' AS country_code, 'Sharjah' AS city_name, 'الشارقة' AS city_name_ar UNION ALL
    SELECT 'AF' AS country_code, 'Kabul' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'AG' AS country_code, 'Saint John''s' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'AI' AS country_code, 'The Valley' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'AL' AS country_code, 'Tirana' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'AM' AS country_code, 'Yerevan' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'AO' AS country_code, 'Luanda' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'AR' AS country_code, 'Buenos Aires' AS city_name, 'بوينس آيرس' AS city_name_ar UNION ALL
    SELECT 'AR' AS country_code, 'Cordoba' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'AR' AS country_code, 'La Plata' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'AR' AS country_code, 'Mar del Plata' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'AR' AS country_code, 'Mendoza' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'AR' AS country_code, 'Rosario' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'AS' AS country_code, 'Pago Pago' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'AT' AS country_code, 'Graz' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'AT' AS country_code, 'Innsbruck' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'AT' AS country_code, 'Linz' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'AT' AS country_code, 'Salzburg' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'AT' AS country_code, 'Vienna' AS city_name, 'فيينا' AS city_name_ar UNION ALL
    SELECT 'AU' AS country_code, 'Adelaide' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'AU' AS country_code, 'Brisbane' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'AU' AS country_code, 'Canberra' AS city_name, 'كانبرا' AS city_name_ar UNION ALL
    SELECT 'AU' AS country_code, 'Gold Coast' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'AU' AS country_code, 'Melbourne' AS city_name, 'ملبورن' AS city_name_ar UNION ALL
    SELECT 'AU' AS country_code, 'Perth' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'AU' AS country_code, 'Sydney' AS city_name, 'سيدني' AS city_name_ar UNION ALL
    SELECT 'AW' AS country_code, 'Oranjestad' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'AZ' AS country_code, 'Baku' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'BA' AS country_code, 'Sarajevo' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'BB' AS country_code, 'Bridgetown' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'BD' AS country_code, 'Chittagong' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'BD' AS country_code, 'Dhaka' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'BD' AS country_code, 'Khulna' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'BD' AS country_code, 'Rajshahi' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'BD' AS country_code, 'Sylhet' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'BE' AS country_code, 'Antwerp' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'BE' AS country_code, 'Bruges' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'BE' AS country_code, 'Brussels' AS city_name, 'بروكسل' AS city_name_ar UNION ALL
    SELECT 'BE' AS country_code, 'Ghent' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'BE' AS country_code, 'Leuven' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'BE' AS country_code, 'Liege' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'BF' AS country_code, 'Ouagadougou' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'BG' AS country_code, 'Sofia' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'BH' AS country_code, 'Hamad Town' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'BH' AS country_code, 'Manama' AS city_name, 'المنامة' AS city_name_ar UNION ALL
    SELECT 'BH' AS country_code, 'Muharraq' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'BH' AS country_code, 'Riffa' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'BI' AS country_code, 'Bujumbura' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'BJ' AS country_code, 'Porto-Novo' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'BM' AS country_code, 'Hamilton' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'BN' AS country_code, 'Bandar Seri Begawan' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'BO' AS country_code, 'Sucre' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'BR' AS country_code, 'Belo Horizonte' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'BR' AS country_code, 'Brasilia' AS city_name, 'برازيليا' AS city_name_ar UNION ALL
    SELECT 'BR' AS country_code, 'Brasília' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'BR' AS country_code, 'Curitiba' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'BR' AS country_code, 'Porto Alegre' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'BR' AS country_code, 'Recife' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'BR' AS country_code, 'Rio de Janeiro' AS city_name, 'ريو دي جانيرو' AS city_name_ar UNION ALL
    SELECT 'BR' AS country_code, 'Salvador' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'BR' AS country_code, 'Sao Paulo' AS city_name, 'ساو باولو' AS city_name_ar UNION ALL
    SELECT 'BS' AS country_code, 'Nassau' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'BT' AS country_code, 'Thimphu' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'BW' AS country_code, 'Gaborone' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'BY' AS country_code, 'Minsk' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'BZ' AS country_code, 'Belmopan' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CA' AS country_code, 'Calgary' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CA' AS country_code, 'Edmonton' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CA' AS country_code, 'Montreal' AS city_name, 'مونتريال' AS city_name_ar UNION ALL
    SELECT 'CA' AS country_code, 'Ottawa' AS city_name, 'أوتاوا' AS city_name_ar UNION ALL
    SELECT 'CA' AS country_code, 'Quebec City' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CA' AS country_code, 'Toronto' AS city_name, 'تورونتو' AS city_name_ar UNION ALL
    SELECT 'CA' AS country_code, 'Vancouver' AS city_name, 'فانكوفر' AS city_name_ar UNION ALL
    SELECT 'CA' AS country_code, 'Winnipeg' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CC' AS country_code, 'West Island' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CD' AS country_code, 'Kinshasa' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CF' AS country_code, 'Bangui' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CG' AS country_code, 'Brazzaville' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CH' AS country_code, 'Basel' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CH' AS country_code, 'Bern' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CH' AS country_code, 'Geneva' AS city_name, 'جنيف' AS city_name_ar UNION ALL
    SELECT 'CH' AS country_code, 'Lausanne' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CH' AS country_code, 'Zurich' AS city_name, 'زيورخ' AS city_name_ar UNION ALL
    SELECT 'CI' AS country_code, 'Abidjan' AS city_name, 'أبيدجان' AS city_name_ar UNION ALL
    SELECT 'CI' AS country_code, 'Bouake' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CI' AS country_code, 'San-Pedro' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CI' AS country_code, 'Yamoussoukro' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CK' AS country_code, 'Avarua' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CL' AS country_code, 'Antofagasta' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CL' AS country_code, 'Concepcion' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CL' AS country_code, 'Santiago' AS city_name, 'سانتياغو' AS city_name_ar UNION ALL
    SELECT 'CL' AS country_code, 'Valparaiso' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CL' AS country_code, 'Vina del Mar' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CM' AS country_code, 'Bafoussam' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CM' AS country_code, 'Bamenda' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CM' AS country_code, 'Douala' AS city_name, 'دوالا' AS city_name_ar UNION ALL
    SELECT 'CM' AS country_code, 'Garoua' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CM' AS country_code, 'Yaoundé' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CN' AS country_code, 'Beijing' AS city_name, 'بكين' AS city_name_ar UNION ALL
    SELECT 'CN' AS country_code, 'Chengdu' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CN' AS country_code, 'Chongqing' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CN' AS country_code, 'Guangzhou' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CN' AS country_code, 'Hangzhou' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CN' AS country_code, 'Nanjing' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CN' AS country_code, 'Shanghai' AS city_name, 'شنغهاي' AS city_name_ar UNION ALL
    SELECT 'CN' AS country_code, 'Shenzhen' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CN' AS country_code, 'Wuhan' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CN' AS country_code, 'Xi''an' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CO' AS country_code, 'Barranquilla' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CO' AS country_code, 'Bogotá' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CO' AS country_code, 'Bucaramanga' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CO' AS country_code, 'Cali' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CO' AS country_code, 'Cartagena' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CO' AS country_code, 'Medellin' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CR' AS country_code, 'San José' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CU' AS country_code, 'Havana' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CV' AS country_code, 'Praia' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CX' AS country_code, 'Flying Fish Cove' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CY' AS country_code, 'Nicosia' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CZ' AS country_code, 'Brno' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CZ' AS country_code, 'Ostrava' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CZ' AS country_code, 'Plzen' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'CZ' AS country_code, 'Prague' AS city_name, 'براغ' AS city_name_ar UNION ALL
    SELECT 'DE' AS country_code, 'Berlin' AS city_name, 'برلين' AS city_name_ar UNION ALL
    SELECT 'DE' AS country_code, 'Cologne' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'DE' AS country_code, 'Dortmund' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'DE' AS country_code, 'Dusseldorf' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'DE' AS country_code, 'Frankfurt' AS city_name, 'فرانكفورت' AS city_name_ar UNION ALL
    SELECT 'DE' AS country_code, 'Hamburg' AS city_name, 'هامبورغ' AS city_name_ar UNION ALL
    SELECT 'DE' AS country_code, 'Leipzig' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'DE' AS country_code, 'Munich' AS city_name, 'ميونخ' AS city_name_ar UNION ALL
    SELECT 'DE' AS country_code, 'Stuttgart' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'DJ' AS country_code, 'Djibouti' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'DK' AS country_code, 'Aalborg' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'DK' AS country_code, 'Aarhus' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'DK' AS country_code, 'Copenhagen' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'DK' AS country_code, 'Odense' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'DM' AS country_code, 'Roseau' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'DO' AS country_code, 'Santo Domingo' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'DZ' AS country_code, 'Algiers' AS city_name, 'الجزائر' AS city_name_ar UNION ALL
    SELECT 'DZ' AS country_code, 'Annaba' AS city_name, 'عنابة' AS city_name_ar UNION ALL
    SELECT 'DZ' AS country_code, 'Batna' AS city_name, 'باتنة' AS city_name_ar UNION ALL
    SELECT 'DZ' AS country_code, 'Blida' AS city_name, 'البليدة' AS city_name_ar UNION ALL
    SELECT 'DZ' AS country_code, 'Constantine' AS city_name, 'قسنطينة' AS city_name_ar UNION ALL
    SELECT 'DZ' AS country_code, 'Oran' AS city_name, 'وهران' AS city_name_ar UNION ALL
    SELECT 'DZ' AS country_code, 'Setif' AS city_name, 'سطيف' AS city_name_ar UNION ALL
    SELECT 'DZ' AS country_code, 'Tlemcen' AS city_name, 'تلمسان' AS city_name_ar UNION ALL
    SELECT 'EC' AS country_code, 'Quito' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'EE' AS country_code, 'Tallinn' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'EG' AS country_code, 'Alexandria' AS city_name, 'الإسكندرية' AS city_name_ar UNION ALL
    SELECT 'EG' AS country_code, 'Aswan' AS city_name, 'أسوان' AS city_name_ar UNION ALL
    SELECT 'EG' AS country_code, 'Cairo' AS city_name, 'القاهرة' AS city_name_ar UNION ALL
    SELECT 'EG' AS country_code, 'Giza' AS city_name, 'الجيزة' AS city_name_ar UNION ALL
    SELECT 'EG' AS country_code, 'Luxor' AS city_name, 'الأقصر' AS city_name_ar UNION ALL
    SELECT 'EG' AS country_code, 'Mansoura' AS city_name, 'المنصورة' AS city_name_ar UNION ALL
    SELECT 'EG' AS country_code, 'Port Said' AS city_name, 'بورسعيد' AS city_name_ar UNION ALL
    SELECT 'EG' AS country_code, 'Suez' AS city_name, 'السويس' AS city_name_ar UNION ALL
    SELECT 'EG' AS country_code, 'Tanta' AS city_name, 'طنطا' AS city_name_ar UNION ALL
    SELECT 'EH' AS country_code, 'El Aaiún' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'ER' AS country_code, 'Asmara' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'ES' AS country_code, 'Barcelona' AS city_name, 'برشلونة' AS city_name_ar UNION ALL
    SELECT 'ES' AS country_code, 'Bilbao' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'ES' AS country_code, 'Granada' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'ES' AS country_code, 'Madrid' AS city_name, 'مدريد' AS city_name_ar UNION ALL
    SELECT 'ES' AS country_code, 'Malaga' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'ES' AS country_code, 'Seville' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'ES' AS country_code, 'Valencia' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'ES' AS country_code, 'Zaragoza' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'ET' AS country_code, 'Addis Ababa' AS city_name, 'أديس أبابا' AS city_name_ar UNION ALL
    SELECT 'ET' AS country_code, 'Dire Dawa' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'ET' AS country_code, 'Gondar' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'ET' AS country_code, 'Hawassa' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'ET' AS country_code, 'Mekelle' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'FI' AS country_code, 'Espoo' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'FI' AS country_code, 'Helsinki' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'FI' AS country_code, 'Oulu' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'FI' AS country_code, 'Tampere' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'FI' AS country_code, 'Turku' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'FJ' AS country_code, 'Suva' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'FK' AS country_code, 'Stanley' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'FM' AS country_code, 'Palikir' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'FO' AS country_code, 'Tórshavn' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'FR' AS country_code, 'Bordeaux' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'FR' AS country_code, 'Lille' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'FR' AS country_code, 'Lyon' AS city_name, 'ليون' AS city_name_ar UNION ALL
    SELECT 'FR' AS country_code, 'Marseille' AS city_name, 'مرسيليا' AS city_name_ar UNION ALL
    SELECT 'FR' AS country_code, 'Nantes' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'FR' AS country_code, 'Nice' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'FR' AS country_code, 'Paris' AS city_name, 'باريس' AS city_name_ar UNION ALL
    SELECT 'FR' AS country_code, 'Strasbourg' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'FR' AS country_code, 'Toulouse' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'GA' AS country_code, 'Libreville' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'GB' AS country_code, 'Birmingham' AS city_name, 'برمنغهام' AS city_name_ar UNION ALL
    SELECT 'GB' AS country_code, 'Bristol' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'GB' AS country_code, 'Edinburgh' AS city_name, 'إدنبرة' AS city_name_ar UNION ALL
    SELECT 'GB' AS country_code, 'Glasgow' AS city_name, 'غلاسكو' AS city_name_ar UNION ALL
    SELECT 'GB' AS country_code, 'Leeds' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'GB' AS country_code, 'Liverpool' AS city_name, 'ليفربول' AS city_name_ar UNION ALL
    SELECT 'GB' AS country_code, 'Manchester' AS city_name, 'مانشستر' AS city_name_ar UNION ALL
    SELECT 'GB' AS country_code, 'Sheffield' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'GD' AS country_code, 'St. George''s' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'GE' AS country_code, 'Tbilisi' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'GF' AS country_code, 'Cayenne' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'GG' AS country_code, 'St. Peter Port' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'GH' AS country_code, 'Accra' AS city_name, 'أكرا' AS city_name_ar UNION ALL
    SELECT 'GH' AS country_code, 'Kumasi' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'GH' AS country_code, 'Sekondi-Takoradi' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'GH' AS country_code, 'Tamale' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'GI' AS country_code, 'Gibraltar' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'GL' AS country_code, 'Nuuk' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'GM' AS country_code, 'Banjul' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'GN' AS country_code, 'Conakry' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'GP' AS country_code, 'Basse-Terre' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'GQ' AS country_code, 'Malabo' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'GR' AS country_code, 'Athens' AS city_name, 'أثينا' AS city_name_ar UNION ALL
    SELECT 'GR' AS country_code, 'Heraklion' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'GR' AS country_code, 'Larissa' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'GR' AS country_code, 'Patras' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'GR' AS country_code, 'Thessaloniki' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'GS' AS country_code, 'King Edward Point' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'GT' AS country_code, 'Guatemala City' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'GU' AS country_code, 'Hagåtña' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'GW' AS country_code, 'Bissau' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'GY' AS country_code, 'Georgetown' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'HK' AS country_code, 'City of Victoria' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'HN' AS country_code, 'Tegucigalpa' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'HR' AS country_code, 'Zagreb' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'HT' AS country_code, 'Port-au-Prince' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'HU' AS country_code, 'Debrecen' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'HU' AS country_code, 'Miskolc' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'HU' AS country_code, 'Pecs' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'HU' AS country_code, 'Szeged' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'ID' AS country_code, 'Bandung' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'ID' AS country_code, 'Denpasar' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'ID' AS country_code, 'Jakarta' AS city_name, 'جاكرتا' AS city_name_ar UNION ALL
    SELECT 'ID' AS country_code, 'Makassar' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'ID' AS country_code, 'Medan' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'ID' AS country_code, 'Semarang' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'ID' AS country_code, 'Surabaya' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'ID' AS country_code, 'Yogyakarta' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'IE' AS country_code, 'Cork' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'IE' AS country_code, 'Dublin' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'IE' AS country_code, 'Galway' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'IE' AS country_code, 'Limerick' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'IE' AS country_code, 'Waterford' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'IL' AS country_code, 'Jerusalem' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'IM' AS country_code, 'Douglas' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'IN' AS country_code, 'Ahmedabad' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'IN' AS country_code, 'Bengaluru' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'IN' AS country_code, 'Chennai' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'IN' AS country_code, 'Delhi' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'IN' AS country_code, 'Hyderabad' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'IN' AS country_code, 'Jaipur' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'IN' AS country_code, 'Kolkata' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'IN' AS country_code, 'Mumbai' AS city_name, 'مومباي' AS city_name_ar UNION ALL
    SELECT 'IN' AS country_code, 'New Delhi' AS city_name, 'نيودلهي' AS city_name_ar UNION ALL
    SELECT 'IN' AS country_code, 'Pune' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'IO' AS country_code, 'Diego Garcia' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'IQ' AS country_code, 'Baghdad' AS city_name, 'بغداد' AS city_name_ar UNION ALL
    SELECT 'IQ' AS country_code, 'Basra' AS city_name, 'البصرة' AS city_name_ar UNION ALL
    SELECT 'IQ' AS country_code, 'Erbil' AS city_name, 'أربيل' AS city_name_ar UNION ALL
    SELECT 'IQ' AS country_code, 'Karbala' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'IQ' AS country_code, 'Mosul' AS city_name, 'الموصل' AS city_name_ar UNION ALL
    SELECT 'IQ' AS country_code, 'Najaf' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'IQ' AS country_code, 'Sulaymaniyah' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'IR' AS country_code, 'Tehran' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'IS' AS country_code, 'Reykjavik' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'IT' AS country_code, 'Bologna' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'IT' AS country_code, 'Florence' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'IT' AS country_code, 'Genoa' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'IT' AS country_code, 'Milan' AS city_name, 'ميلانو' AS city_name_ar UNION ALL
    SELECT 'IT' AS country_code, 'Naples' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'IT' AS country_code, 'Palermo' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'IT' AS country_code, 'Rome' AS city_name, 'روما' AS city_name_ar UNION ALL
    SELECT 'IT' AS country_code, 'Turin' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'IT' AS country_code, 'Venice' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'JE' AS country_code, 'Saint Helier' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'JM' AS country_code, 'Kingston' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'JO' AS country_code, 'Amman' AS city_name, 'عمّان' AS city_name_ar UNION ALL
    SELECT 'JO' AS country_code, 'Aqaba' AS city_name, 'العقبة' AS city_name_ar UNION ALL
    SELECT 'JO' AS country_code, 'Irbid' AS city_name, 'إربد' AS city_name_ar UNION ALL
    SELECT 'JO' AS country_code, 'Madaba' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'JO' AS country_code, 'Zarqa' AS city_name, 'الزرقاء' AS city_name_ar UNION ALL
    SELECT 'JP' AS country_code, 'Fukuoka' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'JP' AS country_code, 'Kobe' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'JP' AS country_code, 'Kyoto' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'JP' AS country_code, 'Nagoya' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'JP' AS country_code, 'Osaka' AS city_name, 'أوساكا' AS city_name_ar UNION ALL
    SELECT 'JP' AS country_code, 'Sapporo' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'JP' AS country_code, 'Tokyo' AS city_name, 'طوكيو' AS city_name_ar UNION ALL
    SELECT 'JP' AS country_code, 'Yokohama' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'KE' AS country_code, 'Eldoret' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'KE' AS country_code, 'Kisumu' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'KE' AS country_code, 'Mombasa' AS city_name, 'مومباسا' AS city_name_ar UNION ALL
    SELECT 'KE' AS country_code, 'Nairobi' AS city_name, 'نيروبي' AS city_name_ar UNION ALL
    SELECT 'KE' AS country_code, 'Nakuru' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'KG' AS country_code, 'Bishkek' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'KH' AS country_code, 'Phnom Penh' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'KI' AS country_code, 'South Tarawa' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'KM' AS country_code, 'Moroni' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'KN' AS country_code, 'Basseterre' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'KP' AS country_code, 'Pyongyang' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'KR' AS country_code, 'Busan' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'KR' AS country_code, 'Daegu' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'KR' AS country_code, 'Daejeon' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'KR' AS country_code, 'Gwangju' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'KR' AS country_code, 'Incheon' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'KR' AS country_code, 'Seoul' AS city_name, 'سيول' AS city_name_ar UNION ALL
    SELECT 'KW' AS country_code, 'Ahmadi' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'KW' AS country_code, 'Hawalli' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'KW' AS country_code, 'Kuwait City' AS city_name, 'مدينة الكويت' AS city_name_ar UNION ALL
    SELECT 'KW' AS country_code, 'Salmiya' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'KY' AS country_code, 'George Town' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'KZ' AS country_code, 'Astana' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'LA' AS country_code, 'Vientiane' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'LB' AS country_code, 'Beirut' AS city_name, 'بيروت' AS city_name_ar UNION ALL
    SELECT 'LB' AS country_code, 'Byblos' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'LB' AS country_code, 'Sidon' AS city_name, 'صيدا' AS city_name_ar UNION ALL
    SELECT 'LB' AS country_code, 'Tripoli' AS city_name, 'طرابلس' AS city_name_ar UNION ALL
    SELECT 'LB' AS country_code, 'Tyre' AS city_name, 'صور' AS city_name_ar UNION ALL
    SELECT 'LB' AS country_code, 'Zahle' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'LC' AS country_code, 'Castries' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'LI' AS country_code, 'Vaduz' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'LK' AS country_code, 'Colombo' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'LR' AS country_code, 'Monrovia' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'LS' AS country_code, 'Maseru' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'LT' AS country_code, 'Vilnius' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'LU' AS country_code, 'Luxembourg' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'LV' AS country_code, 'Riga' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'LY' AS country_code, 'Ajdabiya' AS city_name, 'أجدابيا' AS city_name_ar UNION ALL
    SELECT 'LY' AS country_code, 'Benghazi' AS city_name, 'بنغازي' AS city_name_ar UNION ALL
    SELECT 'LY' AS country_code, 'Derna' AS city_name, 'درنة' AS city_name_ar UNION ALL
    SELECT 'LY' AS country_code, 'Gharyan' AS city_name, 'غريان' AS city_name_ar UNION ALL
    SELECT 'LY' AS country_code, 'Misrata' AS city_name, 'مصراتة' AS city_name_ar UNION ALL
    SELECT 'LY' AS country_code, 'Sabha' AS city_name, 'سبها' AS city_name_ar UNION ALL
    SELECT 'LY' AS country_code, 'Tobruk' AS city_name, 'طبرق' AS city_name_ar UNION ALL
    SELECT 'LY' AS country_code, 'Tripoli' AS city_name, 'طرابلس' AS city_name_ar UNION ALL
    SELECT 'LY' AS country_code, 'Zawiya' AS city_name, 'الزاوية' AS city_name_ar UNION ALL
    SELECT 'MA' AS country_code, 'Agadir' AS city_name, 'أكادير' AS city_name_ar UNION ALL
    SELECT 'MA' AS country_code, 'Fes' AS city_name, 'فاس' AS city_name_ar UNION ALL
    SELECT 'MA' AS country_code, 'Rabat' AS city_name, 'الرباط' AS city_name_ar UNION ALL
    SELECT 'MA' AS country_code, 'Tangier' AS city_name, 'طنجة' AS city_name_ar UNION ALL
    SELECT 'MC' AS country_code, 'Monaco' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'MD' AS country_code, 'Chișinău' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'MG' AS country_code, 'Antananarivo' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'MH' AS country_code, 'Majuro' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'MK' AS country_code, 'Skopje' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'ML' AS country_code, 'Bamako' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'MN' AS country_code, 'Ulan Bator' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'MP' AS country_code, 'Saipan' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'MQ' AS country_code, 'Fort-de-France' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'MR' AS country_code, 'Nouakchott' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'MS' AS country_code, 'Plymouth' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'MT' AS country_code, 'Valletta' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'MU' AS country_code, 'Port Louis' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'MV' AS country_code, 'Malé' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'MW' AS country_code, 'Lilongwe' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'MX' AS country_code, 'Cancun' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'MX' AS country_code, 'Guadalajara' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'MX' AS country_code, 'Leon' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'MX' AS country_code, 'Merida' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'MX' AS country_code, 'Mexico City' AS city_name, 'مكسيكو سيتي' AS city_name_ar UNION ALL
    SELECT 'MX' AS country_code, 'Monterrey' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'MX' AS country_code, 'Puebla' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'MX' AS country_code, 'Tijuana' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'MY' AS country_code, 'George Town' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'MY' AS country_code, 'Ipoh' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'MY' AS country_code, 'Johor Bahru' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'MY' AS country_code, 'Kota Kinabalu' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'MY' AS country_code, 'Kuala Lumpur' AS city_name, 'كوالالمبور' AS city_name_ar UNION ALL
    SELECT 'MY' AS country_code, 'Kuching' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'MZ' AS country_code, 'Maputo' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'NA' AS country_code, 'Windhoek' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'NC' AS country_code, 'Nouméa' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'NE' AS country_code, 'Niamey' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'NF' AS country_code, 'Kingston' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'NG' AS country_code, 'Abuja' AS city_name, 'أبوجا' AS city_name_ar UNION ALL
    SELECT 'NG' AS country_code, 'Benin City' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'NG' AS country_code, 'Enugu' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'NG' AS country_code, 'Ibadan' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'NG' AS country_code, 'Kano' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'NG' AS country_code, 'Lagos' AS city_name, 'لاغوس' AS city_name_ar UNION ALL
    SELECT 'NG' AS country_code, 'Port Harcourt' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'NI' AS country_code, 'Managua' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'NL' AS country_code, 'Amsterdam' AS city_name, 'أمستردام' AS city_name_ar UNION ALL
    SELECT 'NL' AS country_code, 'Eindhoven' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'NL' AS country_code, 'Groningen' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'NL' AS country_code, 'Rotterdam' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'NL' AS country_code, 'The Hague' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'NL' AS country_code, 'Utrecht' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'NO' AS country_code, 'Bergen' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'NO' AS country_code, 'Oslo' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'NO' AS country_code, 'Stavanger' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'NO' AS country_code, 'Tromso' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'NO' AS country_code, 'Trondheim' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'NP' AS country_code, 'Biratnagar' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'NP' AS country_code, 'Kathmandu' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'NP' AS country_code, 'Lalitpur' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'NP' AS country_code, 'Pokhara' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'NR' AS country_code, 'Yaren' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'NU' AS country_code, 'Alofi' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'NZ' AS country_code, 'Auckland' AS city_name, 'أوكلاند' AS city_name_ar UNION ALL
    SELECT 'NZ' AS country_code, 'Christchurch' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'NZ' AS country_code, 'Dunedin' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'NZ' AS country_code, 'Hamilton' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'NZ' AS country_code, 'Wellington' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'OM' AS country_code, 'Muscat' AS city_name, 'مسقط' AS city_name_ar UNION ALL
    SELECT 'OM' AS country_code, 'Nizwa' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'OM' AS country_code, 'Salalah' AS city_name, 'صلالة' AS city_name_ar UNION ALL
    SELECT 'OM' AS country_code, 'Sohar' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'OM' AS country_code, 'Sur' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'PA' AS country_code, 'Panama City' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'PE' AS country_code, 'Arequipa' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'PE' AS country_code, 'Chiclayo' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'PE' AS country_code, 'Cusco' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'PE' AS country_code, 'Lima' AS city_name, 'ليما' AS city_name_ar UNION ALL
    SELECT 'PE' AS country_code, 'Trujillo' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'PF' AS country_code, 'Papeetē' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'PG' AS country_code, 'Port Moresby' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'PH' AS country_code, 'Baguio' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'PH' AS country_code, 'Cebu City' AS city_name, 'مدينة سيبو' AS city_name_ar UNION ALL
    SELECT 'PH' AS country_code, 'Davao City' AS city_name, 'مدينة دافاو' AS city_name_ar UNION ALL
    SELECT 'PH' AS country_code, 'Iloilo City' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'PH' AS country_code, 'Makati' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'PH' AS country_code, 'Manila' AS city_name, 'مانيلا' AS city_name_ar UNION ALL
    SELECT 'PH' AS country_code, 'Quezon City' AS city_name, 'مدينة كويزون' AS city_name_ar UNION ALL
    SELECT 'PH' AS country_code, 'Taguig' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'PK' AS country_code, 'Faisalabad' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'PK' AS country_code, 'Islamabad' AS city_name, 'إسلام آباد' AS city_name_ar UNION ALL
    SELECT 'PK' AS country_code, 'Karachi' AS city_name, 'كراتشي' AS city_name_ar UNION ALL
    SELECT 'PK' AS country_code, 'Lahore' AS city_name, 'لاهور' AS city_name_ar UNION ALL
    SELECT 'PK' AS country_code, 'Multan' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'PK' AS country_code, 'Peshawar' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'PK' AS country_code, 'Rawalpindi' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'PL' AS country_code, 'Gdansk' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'PL' AS country_code, 'Krakow' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'PL' AS country_code, 'Lodz' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'PL' AS country_code, 'Poznan' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'PL' AS country_code, 'Szczecin' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'PL' AS country_code, 'Warsaw' AS city_name, 'وارسو' AS city_name_ar UNION ALL
    SELECT 'PL' AS country_code, 'Wroclaw' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'PM' AS country_code, 'Saint-Pierre' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'PN' AS country_code, 'Adamstown' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'PR' AS country_code, 'San Juan' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'PT' AS country_code, 'Braga' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'PT' AS country_code, 'Coimbra' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'PT' AS country_code, 'Faro' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'PT' AS country_code, 'Lisbon' AS city_name, 'لشبونة' AS city_name_ar UNION ALL
    SELECT 'PT' AS country_code, 'Porto' AS city_name, 'بورتو' AS city_name_ar UNION ALL
    SELECT 'PT' AS country_code, 'Vila Nova de Gaia' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'PW' AS country_code, 'Ngerulmud' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'PY' AS country_code, 'Asunción' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'QA' AS country_code, 'Al Khor' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'QA' AS country_code, 'Al Rayyan' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'QA' AS country_code, 'Al Wakrah' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'QA' AS country_code, 'Doha' AS city_name, 'الدوحة' AS city_name_ar UNION ALL
    SELECT 'RE' AS country_code, 'Saint-Denis' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'RO' AS country_code, 'Brasov' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'RO' AS country_code, 'Bucharest' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'RO' AS country_code, 'Cluj-Napoca' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'RO' AS country_code, 'Constanta' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'RO' AS country_code, 'Iasi' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'RO' AS country_code, 'Timisoara' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'RS' AS country_code, 'Belgrade' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'RU' AS country_code, 'Kazan' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'RU' AS country_code, 'Moscow' AS city_name, 'موسكو' AS city_name_ar UNION ALL
    SELECT 'RU' AS country_code, 'Nizhny Novgorod' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'RU' AS country_code, 'Novosibirsk' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'RU' AS country_code, 'Saint Petersburg' AS city_name, 'سانت بطرسبرغ' AS city_name_ar UNION ALL
    SELECT 'RU' AS country_code, 'Sochi' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'RU' AS country_code, 'Yekaterinburg' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'RW' AS country_code, 'Kigali' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'SA' AS country_code, 'Abha' AS city_name, 'أبها' AS city_name_ar UNION ALL
    SELECT 'SA' AS country_code, 'Dammam' AS city_name, 'الدمام' AS city_name_ar UNION ALL
    SELECT 'SA' AS country_code, 'Jeddah' AS city_name, 'جدة' AS city_name_ar UNION ALL
    SELECT 'SA' AS country_code, 'Khobar' AS city_name, 'الخبر' AS city_name_ar UNION ALL
    SELECT 'SA' AS country_code, 'Mecca' AS city_name, 'مكة المكرمة' AS city_name_ar UNION ALL
    SELECT 'SA' AS country_code, 'Medina' AS city_name, 'المدينة المنورة' AS city_name_ar UNION ALL
    SELECT 'SA' AS country_code, 'Riyadh' AS city_name, 'الرياض' AS city_name_ar UNION ALL
    SELECT 'SA' AS country_code, 'Tabuk' AS city_name, 'تبوك' AS city_name_ar UNION ALL
    SELECT 'SA' AS country_code, 'Taif' AS city_name, 'الطائف' AS city_name_ar UNION ALL
    SELECT 'SB' AS country_code, 'Honiara' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'SC' AS country_code, 'Victoria' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'SD' AS country_code, 'El Obeid' AS city_name, 'الأبيض' AS city_name_ar UNION ALL
    SELECT 'SD' AS country_code, 'Kassala' AS city_name, 'كسلا' AS city_name_ar UNION ALL
    SELECT 'SD' AS country_code, 'Khartoum' AS city_name, 'الخرطوم' AS city_name_ar UNION ALL
    SELECT 'SD' AS country_code, 'Nyala' AS city_name, 'نيالا' AS city_name_ar UNION ALL
    SELECT 'SD' AS country_code, 'Omdurman' AS city_name, 'أم درمان' AS city_name_ar UNION ALL
    SELECT 'SD' AS country_code, 'Port Sudan' AS city_name, 'بورتسودان' AS city_name_ar UNION ALL
    SELECT 'SE' AS country_code, 'Gothenburg' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'SE' AS country_code, 'Malmo' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'SE' AS country_code, 'Stockholm' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'SE' AS country_code, 'Uppsala' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'SG' AS country_code, 'Singapore' AS city_name, 'سنغافورة' AS city_name_ar UNION ALL
    SELECT 'SH' AS country_code, 'Jamestown' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'SI' AS country_code, 'Ljubljana' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'SJ' AS country_code, 'Longyearbyen' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'SK' AS country_code, 'Bratislava' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'SL' AS country_code, 'Freetown' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'SM' AS country_code, 'City of San Marino' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'SN' AS country_code, 'Dakar' AS city_name, 'داكار' AS city_name_ar UNION ALL
    SELECT 'SN' AS country_code, 'Saint-Louis' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'SN' AS country_code, 'Thies' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'SN' AS country_code, 'Touba' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'SN' AS country_code, 'Ziguinchor' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'SO' AS country_code, 'Mogadishu' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'SR' AS country_code, 'Paramaribo' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'SS' AS country_code, 'Juba' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'ST' AS country_code, 'São Tomé' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'SV' AS country_code, 'San Salvador' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'SY' AS country_code, 'Aleppo' AS city_name, 'حلب' AS city_name_ar UNION ALL
    SELECT 'SY' AS country_code, 'Damascus' AS city_name, 'دمشق' AS city_name_ar UNION ALL
    SELECT 'SY' AS country_code, 'Hama' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'SY' AS country_code, 'Homs' AS city_name, 'حمص' AS city_name_ar UNION ALL
    SELECT 'SY' AS country_code, 'Latakia' AS city_name, 'اللاذقية' AS city_name_ar UNION ALL
    SELECT 'SY' AS country_code, 'Tartus' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'SZ' AS country_code, 'Lobamba' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'TD' AS country_code, 'N''Djamena' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'TF' AS country_code, 'Port-aux-Français' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'TG' AS country_code, 'Lomé' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'TH' AS country_code, 'Bangkok' AS city_name, 'بانكوك' AS city_name_ar UNION ALL
    SELECT 'TH' AS country_code, 'Chiang Mai' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'TH' AS country_code, 'Khon Kaen' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'TH' AS country_code, 'Pattaya' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'TH' AS country_code, 'Phuket' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'TJ' AS country_code, 'Dushanbe' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'TK' AS country_code, 'Fakaofo' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'TL' AS country_code, 'Dili' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'TM' AS country_code, 'Ashgabat' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'TN' AS country_code, 'Bizerte' AS city_name, 'بنزرت' AS city_name_ar UNION ALL
    SELECT 'TN' AS country_code, 'Gabes' AS city_name, 'قابس' AS city_name_ar UNION ALL
    SELECT 'TN' AS country_code, 'Kairouan' AS city_name, 'القيروان' AS city_name_ar UNION ALL
    SELECT 'TN' AS country_code, 'Monastir' AS city_name, 'المنستير' AS city_name_ar UNION ALL
    SELECT 'TN' AS country_code, 'Sfax' AS city_name, 'صفاقس' AS city_name_ar UNION ALL
    SELECT 'TN' AS country_code, 'Sousse' AS city_name, 'سوسة' AS city_name_ar UNION ALL
    SELECT 'TN' AS country_code, 'Tunis' AS city_name, 'تونس' AS city_name_ar UNION ALL
    SELECT 'TO' AS country_code, 'Nuku''alofa' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'TR' AS country_code, 'Adana' AS city_name, 'أضنة' AS city_name_ar UNION ALL
    SELECT 'TR' AS country_code, 'Ankara' AS city_name, 'أنقرة' AS city_name_ar UNION ALL
    SELECT 'TR' AS country_code, 'Antalya' AS city_name, 'أنطاليا' AS city_name_ar UNION ALL
    SELECT 'TR' AS country_code, 'Bursa' AS city_name, 'بورصة' AS city_name_ar UNION ALL
    SELECT 'TR' AS country_code, 'Gaziantep' AS city_name, 'غازي عنتاب' AS city_name_ar UNION ALL
    SELECT 'TR' AS country_code, 'Istanbul' AS city_name, 'إسطنبول' AS city_name_ar UNION ALL
    SELECT 'TR' AS country_code, 'Izmir' AS city_name, 'إزمير' AS city_name_ar UNION ALL
    SELECT 'TR' AS country_code, 'Konya' AS city_name, 'قونية' AS city_name_ar UNION ALL
    SELECT 'TR' AS country_code, 'Trabzon' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'TT' AS country_code, 'Port of Spain' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'TV' AS country_code, 'Funafuti' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'TW' AS country_code, 'Taipei' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'TZ' AS country_code, 'Arusha' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'TZ' AS country_code, 'Dodoma' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'TZ' AS country_code, 'Mwanza' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'TZ' AS country_code, 'Zanzibar City' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'UA' AS country_code, 'Dnipro' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'UA' AS country_code, 'Kharkiv' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'UA' AS country_code, 'Kiev' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'UA' AS country_code, 'Lviv' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'UA' AS country_code, 'Odesa' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'UA' AS country_code, 'Zaporizhzhia' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'UG' AS country_code, 'Entebbe' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'UG' AS country_code, 'Gulu' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'UG' AS country_code, 'Kampala' AS city_name, 'كمبالا' AS city_name_ar UNION ALL
    SELECT 'UG' AS country_code, 'Mbarara' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'US' AS country_code, 'Atlanta' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'US' AS country_code, 'Boston' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'US' AS country_code, 'Chicago' AS city_name, 'شيكاغو' AS city_name_ar UNION ALL
    SELECT 'US' AS country_code, 'Dallas' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'US' AS country_code, 'Houston' AS city_name, 'هيوستن' AS city_name_ar UNION ALL
    SELECT 'US' AS country_code, 'Los Angeles' AS city_name, 'لوس أنجلوس' AS city_name_ar UNION ALL
    SELECT 'US' AS country_code, 'Miami' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'US' AS country_code, 'New York' AS city_name, 'نيويورك' AS city_name_ar UNION ALL
    SELECT 'US' AS country_code, 'Philadelphia' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'US' AS country_code, 'Phoenix' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'US' AS country_code, 'San Antonio' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'US' AS country_code, 'San Diego' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'US' AS country_code, 'San Francisco' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'US' AS country_code, 'San Jose' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'US' AS country_code, 'Seattle' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'US' AS country_code, 'Washington D.C.' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'UY' AS country_code, 'Montevideo' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'UZ' AS country_code, 'Tashkent' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'VC' AS country_code, 'Kingstown' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'VE' AS country_code, 'Caracas' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'VN' AS country_code, 'Can Tho' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'VN' AS country_code, 'Da Nang' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'VN' AS country_code, 'Hai Phong' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'VN' AS country_code, 'Hanoi' AS city_name, 'هانوي' AS city_name_ar UNION ALL
    SELECT 'VN' AS country_code, 'Ho Chi Minh City' AS city_name, 'مدينة هو تشي منه' AS city_name_ar UNION ALL
    SELECT 'VN' AS country_code, 'Hue' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'VU' AS country_code, 'Port Vila' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'WF' AS country_code, 'Mata-Utu' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'WS' AS country_code, 'Apia' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'YE' AS country_code, 'Aden' AS city_name, 'عدن' AS city_name_ar UNION ALL
    SELECT 'YE' AS country_code, 'Hodeidah' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'YE' AS country_code, 'Ibb' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'YE' AS country_code, 'Mukalla' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'YE' AS country_code, 'Sana''a' AS city_name, 'صنعاء' AS city_name_ar UNION ALL
    SELECT 'YE' AS country_code, 'Taiz' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'YT' AS country_code, 'Mamoudzou' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'ZA' AS country_code, 'Bloemfontein' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'ZA' AS country_code, 'Cape Town' AS city_name, 'كيب تاون' AS city_name_ar UNION ALL
    SELECT 'ZA' AS country_code, 'Durban' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'ZA' AS country_code, 'Gqeberha' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'ZA' AS country_code, 'Johannesburg' AS city_name, 'جوهانسبرغ' AS city_name_ar UNION ALL
    SELECT 'ZA' AS country_code, 'Pretoria' AS city_name, 'بريتوريا' AS city_name_ar UNION ALL
    SELECT 'ZM' AS country_code, 'Lusaka' AS city_name, NULL AS city_name_ar UNION ALL
    SELECT 'ZW' AS country_code, 'Harare' AS city_name, NULL AS city_name_ar
) x ON x.country_code = c.country_code
ON DUPLICATE KEY UPDATE
    city_name_ar = VALUES(city_name_ar),
    is_active = 1;

-- Review totals
SELECT COUNT(*) AS countries_count FROM countries;
SELECT COUNT(*) AS cities_count FROM cities;

-- Note: Country calling codes are dialing prefixes, not unique identifiers.