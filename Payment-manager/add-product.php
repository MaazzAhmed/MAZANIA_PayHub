<?php
$key = $_GET['key'];
require_once('urlpath.php');

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="shortcut icon" href="public/fav.png" type="image/x-icon">
    <meta name="robots" content="noindex,nofollow">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="assets/style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Add New Product</title>
</head>

<body class="min-h-screen">
    <div class="min-h-screen flex items-center justify-center lg:p-6 p-2">
        <div class="w-full max-w-7xl main-container rounded-lg overflow-hidden">
            <!-- Header -->
            <div class="header-section px-8 py-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-semibold text-gray-900 mb-1">Add New Product</h1>
                        <p class="text-gray-600">Create and configure your product details</p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <a href="index.php?key=<?php echo $key ?>">
                            <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                                <i class="fa-solid fa-backward text-gray-600"></i>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <form id="productForm" class="lg:p-8 p-4" enctype="multipart/form-data">
                <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
                    <input type="hidden" name="_token" value="<?php echo bin2hex(random_bytes(16)); ?>">

                    <!-- Left Column - Basic Info -->
                    <div class="xl:col-span-2 space-y-6">
                        <!-- Product Information -->
                        <div class="section-card rounded-lg p-6">
                            <h3 class="section-title text-lg mb-5 flex items-center">
                                <div class="w-5 h-5 bg-blue-100 rounded flex items-center justify-center mr-3">
                                    <i class="fas fa-info text-blue-600 text-xs"></i>
                                </div>
                                Product Information
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="md:col-span-2">
                                    <label class="block label-text text-sm mb-2">Product Name *</label>
                                    <input type="text" id="productName" name="productName" required
                                        class="input-field w-full px-4 py-3 rounded-lg"
                                        placeholder="Enter product name">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block label-text text-sm mb-2">Product Description *</label>
                                    <textarea id="productDescription" name="productDescription" required rows="4"
                                        class="input-field w-full px-4 py-3 rounded-lg resize-none"
                                        placeholder="Describe your product features and benefits..."></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Product Image -->
                        <div class="section-card rounded-lg p-6">
                            <h3 class="section-title text-lg mb-5 flex items-center">
                                <div class="w-5 h-5 bg-green-100 rounded flex items-center justify-center mr-3">
                                    <i class="fas fa-image text-green-600 text-xs"></i>
                                </div>
                                Product Image
                            </h3>
                            <div class="file-upload-area rounded-lg p-8 text-center cursor-pointer" id="fileUploadArea">
                                <input type="file" id="productImage" name="productImage" accept="image/*" class="hidden" required>
                                <div id="uploadContent">
                                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                                        <i class="fas fa-cloud-upload-alt text-gray-500 text-xl"></i>
                                    </div>
                                    <p class="text-gray-700 font-medium mb-1">Click to upload or drag and drop</p>
                                    <p class="text-sm text-gray-500">PNG, JPG, GIF up to 10MB</p>
                                </div>
                                <div id="imagePreview" class="hidden">
                                    <img id="previewImg" class="max-w-full h-32 object-cover rounded-lg mx-auto mb-3">
                                    <p id="fileName" class="text-sm text-gray-600 mb-3"></p>
                                    <button type="button" id="removeImage" class="text-red-600 text-sm hover:text-red-700 font-medium">
                                        <i class="fas fa-trash mr-1"></i>Remove Image
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Billing Configuration -->
                        <div class="section-card rounded-lg p-6">
                            <h3 class="section-title text-lg mb-5 flex items-center">
                                <div class="w-5 h-5 bg-purple-100 rounded flex items-center justify-center mr-3">
                                    <i class="fas fa-credit-card text-purple-600 text-xs"></i>
                                </div>
                                Billing Configuration
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block label-text text-sm mb-2">Billing Type *</label>
                                    <select id="billingType" name="billingType" required
                                        class="input-field w-full px-4 py-3 rounded-lg">
                                        <option value="">Select billing type</option>
                                        <option value="one-time">One Time Payment</option>
                                        <option value="recurring">Recurring Payment</option>
                                    </select>
                                </div>
                                <div id="billingPeriodSection" class="hidden">
                                    <label class="block label-text text-sm mb-2">Billing Period *</label>
                                    <select id="billingPeriod" name="billingPeriod"
                                        class="input-field w-full px-4 py-3 rounded-lg">
                                        <option value="">Select period</option>
                                        <option value="weekly">Weekly</option>
                                        <option value="monthly">Monthly</option>
                                        <option value="quarterly">Every 3 Months</option>
                                        <option value="semi-annually">Every 6 Months</option>
                                        <option value="yearly">Yearly</option>
                                        <option value="custom">Custom Period</option>
                                    </select>
                                </div>
                            </div>

                            <div id="customBillingSection" class="hidden mt-6">
                                <label class="block label-text text-sm mb-2">Custom Billing Period *</label>
                                <div class="grid grid-cols-2 gap-4">
                                    <input type="number" id="customNumber" name="customNumber"
                                        class="input-field px-4 py-3 rounded-lg"
                                        placeholder="Enter number">
                                    <select id="customUnit" name="customUnit"
                                        class="input-field px-4 py-3 rounded-lg">
                                        <option value="">Select unit</option>
                                        <option value="day">Days</option>
                                        <option value="week">Weeks</option>
                                        <option value="month">Months</option>
                                        <option value="year">Years</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column - Pricing & Actions -->
                    <div class="space-y-6">
                        <!-- Pricing Configuration -->
                        <div class="section-card rounded-lg p-6">
                            <h3 class="section-title text-lg mb-5 flex items-center">
                                <div class="w-5 h-5 bg-yellow-100 rounded flex items-center justify-center mr-3">
                                    <i class="fas fa-dollar-sign text-yellow-600 text-xs"></i>
                                </div>
                                Pricing
                            </h3>
                            <div class="space-y-4">
                                <div id="pricingModelSection" class="hidden">
                                    <label class="block label-text text-sm mb-2">Pricing Model *</label>
                                    <select id="pricingModel" name="pricingModel"
                                        class="input-field w-full px-4 py-3 rounded-lg">
                                        <option value="">Select pricing model</option>
                                        <option value="fixed">Fixed Price</option>
                                        <option value="customer-chooses" id="customerChoosesOption">Customer Sets Price</option>
                                    </select>
                                </div>

                                <div id="priceSection" class="hidden">
                                    <label class="block label-text text-sm mb-2">Price *</label>
                                    <input type="number" id="price" name="price" step="0.01" min="0"
                                        class="input-field w-full px-4 py-3 rounded-lg"
                                        placeholder="0.00">
                                </div>

                                <div id="currencySection" class="hidden">
                                    <label class="block label-text text-sm mb-2">Currency *</label>
                                    <div class="relative">
                                        <div id="currencySelector"
                                            class="input-field w-full px-4 py-3 rounded-lg cursor-pointer flex justify-between items-center">
                                            <span id="selectedCurrency" class="text-gray-500">Select currency</span>
                                            <i class="fas fa-chevron-down text-gray-400"></i>
                                        </div>
                                        <div id="currencyDropdown" class="hidden absolute z-10 w-full mt-2 currency-dropdown rounded-lg">
                                            <div class="p-3 border-b border-gray-200">
                                                <input type="text" id="currencySearch" placeholder="Search currencies..."
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                            </div>
                                            <div class="max-h-48 overflow-y-auto" id="currencyList"></div>
                                        </div>
                                        <input type="hidden" id="selectedCurrencyValue" name="currency" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Preview -->
                        <div class="preview-card rounded-lg p-6">
                            <h3 class="section-title text-lg mb-4 flex items-center">
                                <div class="w-5 h-5 bg-gray-100 rounded flex items-center justify-center mr-3">
                                    <i class="fas fa-eye text-gray-600 text-xs"></i>
                                </div>
                                Preview
                            </h3>
                            <div class="space-y-3">
                                <div class="flex justify-between items-center py-2 border-b border-gray-200">
                                    <span class="text-sm text-gray-600">Price</span>
                                    <span class="font-medium text-gray-900" id="previewPrice">--</span>
                                </div>
                                <div class="flex justify-between items-center py-2 border-b border-gray-200">
                                    <span class="text-sm text-gray-600">Billing</span>
                                    <span class="font-medium text-gray-900" id="previewBilling">--</span>
                                </div>
                                <div class="flex justify-between items-center py-2">
                                    <span class="text-sm text-gray-600">Status</span>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Ready to Create
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="space-y-3">
                            <button type="submit" id="submitBtn" name="add-payment"
                                class="btn-primary hover:text-white w-full text-white font-medium py-3 px-6 rounded-lg">
                                <i class="fas fa-plus mr-2"></i>Create Product
                            </button>
                            <button type="button" id="resetBtn"
                                class="btn-secondary w-full font-medium py-3 px-6 rounded-lg">
                                <i class="fas fa-undo mr-2"></i>Reset Form
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
const currencies = [
  {
    code: "USD",
    name: "US Dollar",
    symbol: "$",
  },
  {
    code: "AED",
    name: "UAE Dirham",
    symbol: "د.إ",
  },
  {
    code: "AFN",
    name: "Afghan Afghani",
    symbol: "؋",
  },
  {
    code: "ALL",
    name: "Albanian Lek",
    symbol: "L",
  },
  {
    code: "AMD",
    name: "Armenian Dram",
    symbol: "֏",
  },
  {
    code: "ANG",
    name: "Netherlands Antillean Guilder",
    symbol: "ƒ",
  },
  {
    code: "AOA",
    name: "Angolan Kwanza",
    symbol: "Kz",
  },
  {
    code: "ARS",
    name: "Argentine Peso",
    symbol: "$",
  },
  {
    code: "AUD",
    name: "Australian Dollar",
    symbol: "A$",
  },
  {
    code: "AWG",
    name: "Aruban Florin",
    symbol: "ƒ",
  },
  {
    code: "AZN",
    name: "Azerbaijani Manat",
    symbol: "₼",
  },
  {
    code: "BAM",
    name: "Bosnia-Herzegovina Convertible Mark",
    symbol: "KM",
  },
  {
    code: "BBD",
    name: "Barbadian Dollar",
    symbol: "$",
  },
  {
    code: "BDT",
    name: "Bangladeshi Taka",
    symbol: "৳",
  },
  {
    code: "BGN",
    name: "Bulgarian Lev",
    symbol: "лв",
  },
  {
    code: "BIF",
    name: "Burundian Franc",
    symbol: "FBu",
  },
  {
    code: "BMD",
    name: "Bermudan Dollar",
    symbol: "$",
  },
  {
    code: "BND",
    name: "Brunei Dollar",
    symbol: "$",
  },
  {
    code: "BOB",
    name: "Bolivian Boliviano",
    symbol: "Bs.",
  },
  {
    code: "BRL",
    name: "Brazilian Real",
    symbol: "R$",
  },
  {
    code: "BSD",
    name: "Bahamian Dollar",
    symbol: "$",
  },
  {
    code: "BWP",
    name: "Botswanan Pula",
    symbol: "P",
  },
  {
    code: "BYN",
    name: "Belarusian Ruble",
    symbol: "Br",
  },
  {
    code: "BZD",
    name: "Belize Dollar",
    symbol: "BZ$",
  },
  {
    code: "CAD",
    name: "Canadian Dollar",
    symbol: "C$",
  },
  {
    code: "CDF",
    name: "Congolese Franc",
    symbol: "FC",
  },
  {
    code: "CHF",
    name: "Swiss Franc",
    symbol: "CHF",
  },
  {
    code: "CLP",
    name: "Chilean Peso",
    symbol: "$",
  },
  {
    code: "CNY",
    name: "Chinese Yuan",
    symbol: "¥",
  },
  {
    code: "COP",
    name: "Colombian Peso",
    symbol: "$",
  },
  {
    code: "CRC",
    name: "Costa Rican Colón",
    symbol: "₡",
  },
  {
    code: "CVE",
    name: "Cape Verdean Escudo",
    symbol: "$",
  },
  {
    code: "CZK",
    name: "Czech Koruna",
    symbol: "Kč",
  },
  {
    code: "DJF",
    name: "Djiboutian Franc",
    symbol: "Fdj",
  },
  {
    code: "DKK",
    name: "Danish Krone",
    symbol: "kr",
  },
  {
    code: "DOP",
    name: "Dominican Peso",
    symbol: "RD$",
  },
  {
    code: "DZD",
    name: "Algerian Dinar",
    symbol: "دج",
  },
  {
    code: "EGP",
    name: "Egyptian Pound",
    symbol: "£",
  },
  {
    code: "ETB",
    name: "Ethiopian Birr",
    symbol: "Br",
  },
  {
    code: "EUR",
    name: "Euro",
    symbol: "€",
  },
  {
    code: "FJD",
    name: "Fijian Dollar",
    symbol: "$",
  },
  {
    code: "FKP",
    name: "Falkland Islands Pound",
    symbol: "£",
  },
  {
    code: "GBP",
    name: "British Pound",
    symbol: "£",
  },
  {
    code: "GEL",
    name: "Georgian Lari",
    symbol: "₾",
  },
  {
    code: "GIP",
    name: "Gibraltar Pound",
    symbol: "£",
  },
  {
    code: "GMD",
    name: "Gambian Dalasi",
    symbol: "D",
  },
  {
    code: "GNF",
    name: "Guinean Franc",
    symbol: "FG",
  },
  {
    code: "GTQ",
    name: "Guatemalan Quetzal",
    symbol: "Q",
  },
  {
    code: "GYD",
    name: "Guyanaese Dollar",
    symbol: "$",
  },
  {
    code: "HKD",
    name: "Hong Kong Dollar",
    symbol: "HK$",
  },
  {
    code: "HNL",
    name: "Honduran Lempira",
    symbol: "L",
  },
  {
    code: "HTG",
    name: "Haitian Gourde",
    symbol: "G",
  },
  {
    code: "HUF",
    name: "Hungarian Forint",
    symbol: "Ft",
  },
  {
    code: "IDR",
    name: "Indonesian Rupiah",
    symbol: "Rp",
  },
  {
    code: "ILS",
    name: "Israeli New Sheqel",
    symbol: "₪",
  },
  {
    code: "INR",
    name: "Indian Rupee",
    symbol: "₹",
  },
  {
    code: "ISK",
    name: "Icelandic Króna",
    symbol: "kr",
  },
  {
    code: "JMD",
    name: "Jamaican Dollar",
    symbol: "J$",
  },
  {
    code: "JPY",
    name: "Japanese Yen",
    symbol: "¥",
  },
  {
    code: "KES",
    name: "Kenyan Shilling",
    symbol: "KSh",
  },
  {
    code: "KGS",
    name: "Kyrgystani Som",
    symbol: "лв",
  },
  {
    code: "KHR",
    name: "Cambodian Riel",
    symbol: "៛",
  },
  {
    code: "KMF",
    name: "Comorian Franc",
    symbol: "CF",
  },
  {
    code: "KRW",
    name: "South Korean Won",
    symbol: "₩",
  },
  {
    code: "KYD",
    name: "Cayman Islands Dollar",
    symbol: "$",
  },
  {
    code: "KZT",
    name: "Kazakhstani Tenge",
    symbol: "₸",
  },
  {
    code: "LAK",
    name: "Laotian Kip",
    symbol: "₭",
  },
  {
    code: "LBP",
    name: "Lebanese Pound",
    symbol: "£",
  },
  {
    code: "LKR",
    name: "Sri Lankan Rupee",
    symbol: "₨",
  },
  {
    code: "LRD",
    name: "Liberian Dollar",
    symbol: "$",
  },
  {
    code: "LSL",
    name: "Lesotho Loti",
    symbol: "M",
  },
  {
    code: "MAD",
    name: "Moroccan Dirham",
    symbol: "MAD",
  },
  {
    code: "MDL",
    name: "Moldovan Leu",
    symbol: "L",
  },
  {
    code: "MGA",
    name: "Malagasy Ariary",
    symbol: "Ar",
  },
  {
    code: "MKD",
    name: "Macedonian Denar",
    symbol: "ден",
  },
  {
    code: "MMK",
    name: "Myanma Kyat",
    symbol: "K",
  },
  {
    code: "MNT",
    name: "Mongolian Tugrik",
    symbol: "₮",
  },
  {
    code: "MOP",
    name: "Macanese Pataca",
    symbol: "MOP$",
  },
  {
    code: "MUR",
    name: "Mauritian Rupee",
    symbol: "₨",
  },
  {
    code: "MVR",
    name: "Maldivian Rufiyaa",
    symbol: "Rf",
  },
  {
    code: "MWK",
    name: "Malawian Kwacha",
    symbol: "MK",
  },
  {
    code: "MXN",
    name: "Mexican Peso",
    symbol: "$",
  },
  {
    code: "MYR",
    name: "Malaysian Ringgit",
    symbol: "RM",
  },
  {
    code: "MZN",
    name: "Mozambican Metical",
    symbol: "MT",
  },
  {
    code: "NAD",
    name: "Namibian Dollar",
    symbol: "$",
  },
  {
    code: "NGN",
    name: "Nigerian Naira",
    symbol: "₦",
  },
  {
    code: "NIO",
    name: "Nicaraguan Córdoba",
    symbol: "C$",
  },
  {
    code: "NOK",
    name: "Norwegian Krone",
    symbol: "kr",
  },
  {
    code: "NPR",
    name: "Nepalese Rupee",
    symbol: "₨",
  },
  {
    code: "NZD",
    name: "New Zealand Dollar",
    symbol: "NZ$",
  },
  {
    code: "PAB",
    name: "Panamanian Balboa",
    symbol: "B/.",
  },
  {
    code: "PEN",
    name: "Peruvian Nuevo Sol",
    symbol: "S/.",
  },
  {
    code: "PGK",
    name: "Papua New Guinean Kina",
    symbol: "K",
  },
  {
    code: "PHP",
    name: "Philippine Peso",
    symbol: "₱",
  },
  {
    code: "PKR",
    name: "Pakistani Rupee",
    symbol: "₨",
  },
  {
    code: "PLN",
    name: "Polish Zloty",
    symbol: "zł",
  },
  {
    code: "PYG",
    name: "Paraguayan Guarani",
    symbol: "Gs",
  },
  {
    code: "QAR",
    name: "Qatari Rial",
    symbol: "﷼",
  },
  {
    code: "RON",
    name: "Romanian Leu",
    symbol: "lei",
  },
  {
    code: "RSD",
    name: "Serbian Dinar",
    symbol: "Дин.",
  },
  {
    code: "RUB",
    name: "Russian Ruble",
    symbol: "₽",
  },
  {
    code: "RWF",
    name: "Rwandan Franc",
    symbol: "R₣",
  },
  {
    code: "SAR",
    name: "Saudi Riyal",
    symbol: "﷼",
  },
  {
    code: "SBD",
    name: "Solomon Islands Dollar",
    symbol: "$",
  },
  {
    code: "SCR",
    name: "Seychellois Rupee",
    symbol: "₨",
  },
  {
    code: "SEK",
    name: "Swedish Krona",
    symbol: "kr",
  },
  {
    code: "SGD",
    name: "Singapore Dollar",
    symbol: "S$",
  },
  {
    code: "SHP",
    name: "Saint Helena Pound",
    symbol: "£",
  },
  {
    code: "SLE",
    name: "Sierra Leonean Leone",
    symbol: "Le",
  },
  {
    code: "SOS",
    name: "Somali Shilling",
    symbol: "S",
  },
  {
    code: "SRD",
    name: "Surinamese Dollar",
    symbol: "$",
  },
  {
    code: "STD",
    name: "São Tomé and Príncipe Dobra",
    symbol: "Db",
  },
  {
    code: "SZL",
    name: "Swazi Lilangeni",
    symbol: "E",
  },
  {
    code: "THB",
    name: "Thai Baht",
    symbol: "฿",
  },
  {
    code: "TJS",
    name: "Tajikistani Somoni",
    symbol: "SM",
  },
  {
    code: "TOP",
    name: "Tongan Paʻanga",
    symbol: "T$",
  },
  {
    code: "TRY",
    name: "Turkish Lira",
    symbol: "₺",
  },
  {
    code: "TTD",
    name: "Trinidad and Tobago Dollar",
    symbol: "TT$",
  },
  {
    code: "TWD",
    name: "New Taiwan Dollar",
    symbol: "NT$",
  },
  {
    code: "TZS",
    name: "Tanzanian Shilling",
    symbol: "TSh",
  },
  {
    code: "UAH",
    name: "Ukrainian Hryvnia",
    symbol: "₴",
  },
  {
    code: "UGX",
    name: "Ugandan Shilling",
    symbol: "USh",
  },
  {
    code: "UYU",
    name: "Uruguayan Peso",
    symbol: "$U",
  },
  {
    code: "UZS",
    name: "Uzbekistan Som",
    symbol: "лв",
  },
  {
    code: "VND",
    name: "Vietnamese Dong",
    symbol: "₫",
  },
  {
    code: "VUV",
    name: "Vanuatu Vatu",
    symbol: "VT",
  },
  {
    code: "WST",
    name: "Samoan Tala",
    symbol: "WS$",
  },
  {
    code: "XAF",
    name: "CFA Franc BEAC",
    symbol: "FCFA",
  },
  {
    code: "XCD",
    name: "East Caribbean Dollar",
    symbol: "$",
  },
  {
    code: "XCG",
    name: "Unidad de Fomento",
    symbol: "UF",
  },
  {
    code: "XOF",
    name: "CFA Franc BCEAO",
    symbol: "CFA",
  },
  {
    code: "XPF",
    name: "CFP Franc",
    symbol: "₣",
  },
  {
    code: "YER",
    name: "Yemeni Rial",
    symbol: "﷼",
  },
  {
    code: "ZAR",
    name: "South African Rand",
    symbol: "R",
  },
  {
    code: "ZMW",
    name: "Zambian Kwacha",
    symbol: "ZK",
  },
]

        // DOM elements
        const billingType = document.getElementById('billingType');
        const billingPeriodSection = document.getElementById('billingPeriodSection');
        const billingPeriod = document.getElementById('billingPeriod');
        const customBillingSection = document.getElementById('customBillingSection');
        const pricingModelSection = document.getElementById('pricingModelSection');
        const pricingModel = document.getElementById('pricingModel');
        const priceSection = document.getElementById('priceSection');
        const price = document.getElementById('price');
        const currencySection = document.getElementById('currencySection');
        const customerChoosesOption = document.getElementById('customerChoosesOption');
        const previewPrice = document.getElementById('previewPrice');
        const previewBilling = document.getElementById('previewBilling');

        // File upload elements
        const fileUploadArea = document.getElementById('fileUploadArea');
        const productImage = document.getElementById('productImage');
        const uploadContent = document.getElementById('uploadContent');
        const imagePreview = document.getElementById('imagePreview');
        const previewImg = document.getElementById('previewImg');
        const fileName = document.getElementById('fileName');
        const removeImage = document.getElementById('removeImage');

        // Currency elements
        const currencySelector = document.getElementById('currencySelector');
        const currencyDropdown = document.getElementById('currencyDropdown');
        const currencySearch = document.getElementById('currencySearch');
        const currencyList = document.getElementById('currencyList');
        const selectedCurrency = document.getElementById('selectedCurrency');
        const selectedCurrencyValue = document.getElementById('selectedCurrencyValue');

        // Initialize currency dropdown
        function initializeCurrencyDropdown() {
            renderCurrencies(currencies);
        }

        function renderCurrencies(currenciesToRender) {
            currencyList.innerHTML = '';
            currenciesToRender.forEach(currency => {
                const option = document.createElement('div');
                option.className = 'currency-option px-4 py-3 cursor-pointer flex justify-between items-center hover:bg-gray-50';
                option.innerHTML = `
                    <span class="font-medium text-gray-900">${currency.code}</span>
                    <span class="text-sm text-gray-500">${currency.symbol}</span>
                `;
                option.addEventListener('click', () => selectCurrency(currency));
                currencyList.appendChild(option);
            });
        }

        function selectCurrency(currency) {
            selectedCurrency.textContent = `${currency.code} - ${currency.name}`;
            selectedCurrency.classList.remove('text-gray-500');
            selectedCurrency.classList.add('text-gray-900');
            selectedCurrencyValue.value = currency.code;
            currencyDropdown.classList.add('hidden');
            updatePreview();
        }

        function updatePreview() {
            const priceValue = price.value;
            const currencyValue = selectedCurrencyValue.value;
            const billingValue = billingType.value;
            const periodValue = billingPeriod.value;

            if (priceValue && currencyValue) {
                const currency = currencies.find(c => c.code === currencyValue);
                previewPrice.textContent = `${currency.symbol}${priceValue}`;
            } else if (pricingModel.value === 'customer-chooses') {
                previewPrice.textContent = 'Customer Sets';
            } else {
                previewPrice.textContent = '--';
            }

            if (billingValue) {
                let billingText = billingValue === 'one-time' ? 'One Time' : 'Recurring';
                if (billingValue === 'recurring' && periodValue) {
                    const periodMap = {
                        'weekly': 'Weekly',
                        'monthly': 'Monthly',
                        'quarterly': 'Quarterly',
                        'semi-annually': 'Semi-Annual',
                        'yearly': 'Yearly',
                        'custom': 'Custom'
                    };
                    billingText = periodMap[periodValue] || 'Recurring';
                }
                previewBilling.textContent = billingText;
            } else {
                previewBilling.textContent = '--';
            }
        }

        // Event listeners for preview updates
        price.addEventListener('input', updatePreview);
        billingType.addEventListener('change', updatePreview);
        billingPeriod.addEventListener('change', updatePreview);
        pricingModel.addEventListener('change', updatePreview);

        // Currency search functionality
        currencySearch.addEventListener('input', (e) => {
            const searchTerm = e.target.value.toLowerCase();
            const filteredCurrencies = currencies.filter(currency =>
                currency.code.toLowerCase().includes(searchTerm) ||
                currency.name.toLowerCase().includes(searchTerm)
            );
            renderCurrencies(filteredCurrencies);
        });

        // Currency dropdown toggle
        currencySelector.addEventListener('click', () => {
            currencyDropdown.classList.toggle('hidden');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            if (!currencySelector.contains(e.target) && !currencyDropdown.contains(e.target)) {
                currencyDropdown.classList.add('hidden');
            }
        });

        // File upload functionality
        // File upload functionality
        fileUploadArea.addEventListener('click', () => {
            productImage.click();
        });

        fileUploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            fileUploadArea.classList.add('dragover');
        });

        fileUploadArea.addEventListener('dragleave', () => {
            fileUploadArea.classList.remove('dragover');
        });

        fileUploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            fileUploadArea.classList.remove('dragover');

            const files = e.dataTransfer.files;
            if (files.length > 0) {
                // ✅ Ensure dropped file is actually assigned to the input
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(files[0]);
                productImage.files = dataTransfer.files;

                handleFileSelect(files[0]);
            }
        });

        // When selecting via file picker
        productImage.addEventListener('change', (e) => {
            if (e.target.files.length > 0) {
                handleFileSelect(e.target.files[0]);
            }
        });

        function handleFileSelect(file) {
            if (file && file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    previewImg.src = e.target.result;
                    fileName.textContent = file.name;
                    uploadContent.classList.add('hidden');
                    imagePreview.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }
        }

        removeImage.addEventListener('click', (e) => {
            e.stopPropagation();
            productImage.value = ''; // Clear input
            uploadContent.classList.remove('hidden');
            imagePreview.classList.add('hidden');
        });

        // Billing type change handler
        billingType.addEventListener('change', function() {
            const value = this.value;

            if (value === 'recurring') {
                billingPeriodSection.classList.remove('hidden');
                billingPeriod.required = true;
                customerChoosesOption.style.display = 'none';
            } else if (value === 'one-time') {
                billingPeriodSection.classList.add('hidden');
                customBillingSection.classList.add('hidden');
                billingPeriod.required = false;
                billingPeriod.value = '';
                customerChoosesOption.style.display = 'block';
            } else {
                billingPeriodSection.classList.add('hidden');
                customBillingSection.classList.add('hidden');
                billingPeriod.required = false;
                billingPeriod.value = '';
            }

            if (value) {
                pricingModelSection.classList.remove('hidden');
                pricingModel.required = true;
            } else {
                pricingModelSection.classList.add('hidden');
                priceSection.classList.add('hidden');
                currencySection.classList.add('hidden');
                pricingModel.required = false;
                pricingModel.value = '';
            }
        });

        // Billing period change handler
        billingPeriod.addEventListener('change', function() {
            if (this.value === 'custom') {
                customBillingSection.classList.remove('hidden');
                document.getElementById('customNumber').required = true;
                document.getElementById('customUnit').required = true;
            } else {
                customBillingSection.classList.add('hidden');
                document.getElementById('customNumber').required = false;
                document.getElementById('customUnit').required = false;
                document.getElementById('customNumber').value = '';
                document.getElementById('customUnit').value = '';
            }
        });

        // Pricing model change handler
        pricingModel.addEventListener('change', function() {
            const value = this.value;

            if (value) {
                priceSection.classList.remove('hidden');
                currencySection.classList.remove('hidden');
                selectedCurrencyValue.required = true;

                if (value === 'customer-chooses') {
                    price.disabled = true;
                    price.required = false;
                    price.value = '';
                    price.placeholder = 'Customer will set price';
                } else {
                    price.disabled = false;
                    price.required = true;
                    price.placeholder = '0.00';
                }
            } else {
                priceSection.classList.add('hidden');
                currencySection.classList.add('hidden');
                selectedCurrencyValue.required = false;
                price.required = false;
            }
            updatePreview();
        });

        // Reset button
        document.getElementById('resetBtn').addEventListener('click', function() {
            document.getElementById('productForm').reset();
            billingPeriodSection.classList.add('hidden');
            customBillingSection.classList.add('hidden');
            pricingModelSection.classList.add('hidden');
            priceSection.classList.add('hidden');
            currencySection.classList.add('hidden');
            uploadContent.classList.remove('hidden');
            imagePreview.classList.add('hidden');
            selectedCurrency.textContent = 'Select currency';
            selectedCurrency.classList.remove('text-gray-900');
            selectedCurrency.classList.add('text-gray-500');
            selectedCurrencyValue.value = '';
            updatePreview();
        });

        // Form submission
        document.getElementById('productForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const submitBtn = document.getElementById('submitBtn');
            const originalText = submitBtn.innerHTML;

            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Creating Product...';
            submitBtn.disabled = true;

            // Create FormData object
            const formData = new FormData(document.getElementById('productForm'));

            // Send AJAX request
            fetch('product.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Product Created Successfully',
                            text: 'Your product has been created and is ready for use.',
                            confirmButtonColor: '#1f2937',
                            confirmButtonText: 'Continue',
                            customClass: {
                                popup: 'rounded-lg'
                            }
                        }).then(() => {
                            document.getElementById('resetBtn').click();
                            window.location.href = '<?php echo $url ?>/index.php?key=<?php echo $key ?>';

                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Creation Failed',
                            text: data.message || 'There was an error creating your product. Please check your information and try again.',
                            confirmButtonColor: '#dc2626',
                            confirmButtonText: 'Try Again',
                            customClass: {
                                popup: 'rounded-lg'
                            }
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Network Error',
                        text: 'There was a problem connecting to the server. Please try again.',
                        confirmButtonColor: '#dc2626',
                        confirmButtonText: 'Try Again',
                        customClass: {
                            popup: 'rounded-lg'
                        }
                    });
                })
                .finally(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                });
        });


        // Initialize
        initializeCurrencyDropdown();
        updatePreview();
    </script>
</body>

</html>