<?php
require_once('global.php');
require_once('auth.php');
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
    <title>PayPal Payment Link Generator</title>
    <style>
        .dropdown-content {
            max-height: 200px;
            overflow-y: auto;
        }
    </style>
</head>

<body class="bg-gray-50 min-h-screen py-8">

    <div class="max-w-2xl mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="flex flex-col mx-auto space-y-4 items-center justify-center mb-4">
                <div class="flex items-center ">
                    <i class="fab fa-paypal text-4xl text-blue-600 mr-2"></i>
                    <h1 class="text-3xl font-bold text-gray-900">Payment Link Generator</h1>
                    <h2 class="font-extrabold">&nbsp;<?php echo htmlspecialchars($module); ?></h2>

                </div>

                <?php if ($_SESSION['role'] == 'admin'): ?>

                    <button id="merchant-keys-btn"
                        class="flex-1 bg-orange-500 hover:bg-orange-600 text-white px-5 py-2 rounded-md shadow-lg text-sm font-medium transition-colors duration-200">
                        <i class="fas fa-key mr-2"></i>Paypal Keys
                    </button>
                <?php endif ?>
            </div>
        </div>

        <!-- Main Form Card -->
        <div class="bg-white rounded-xl shadow-xl p-8 border border-gray-200">
            <form id="paypalForm" class="space-y-6">
                <!-- Product Name Field -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-box mr-2 text-blue-600"></i>Product Name
                    </label>
                    <input type="text" id="productName" placeholder="Enter product or service name..."
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                        maxlength="100">
                </div>

                <!-- Price Field -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-dollar-sign mr-2 text-green-600"></i>Price
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500 font-medium">$</span>
                        <input type="number" id="price" step="0.01" min="0.01" placeholder="0.00"
                            class="w-full pl-8 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                            <input type="hidden" id="account" name="account" value="<?php echo htmlspecialchars($module); ?>">
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Minimum amount: $0.01</p>
                </div>

                <!-- Currency Dropdown -->
                <div class="relative">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-coins mr-2 text-yellow-600"></i>Currency
                    </label>
                    <div class="relative">
                        <button type="button" id="currencyButton"
                            class="w-full bg-white border border-gray-300 rounded-lg px-4 py-3 text-left focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 flex items-center justify-between hover:bg-gray-50 transition-colors">
                            <span id="currencyText" class="text-gray-500">Select Currency</span>
                            <i class="fas fa-chevron-down text-gray-400"></i>
                        </button>
                        <div id="currencyDropdown" class="absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg hidden">
                            <div class="p-3 border-b border-gray-200">
                                <input type="text" id="currencySearch" placeholder="Search currencies..."
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div class="dropdown-content" id="currencyList"></div>
                        </div>
                    </div>
                </div>

                <!-- Generate Button -->
                <button type="submit" id="generateBtn"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-4 px-6 rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 shadow-lg">
                    <i class="fas fa-link mr-2"></i>
                    Generate Payment Link
                </button>
            </form>

            <!-- Generated Link Section (Hidden by default) -->
            <div id="linkSection" class="mt-8 p-6 bg-gradient-to-r from-green-50 to-blue-50 rounded-lg border border-green-200 hidden">
                <label class="block text-sm font-semibold text-gray-700 mb-3">
                    <i class="fas fa-link mr-2 text-green-600"></i>Generated Payment Link
                </label>
                <div class="flex items-center space-x-3 mb-3">
                    <input type="text" id="generatedLink" readonly
                        class="flex-1 px-4 py-3 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <button type="button" id="copyBtn"
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-3 rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 shadow-md">
                        <i class="fas fa-copy"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>



    <!-- Merchant Keys Modal -->
    <!-- Merchant Keys Modal -->
    <div id="merchant-keys-modal-backdrop" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div id="merchant-keys-modal-container" class="bg-white rounded-lg shadow-xl max-w-lg w-full">
                <div class="flex items-center justify-between p-6 border-b border-gray-200">
                    <h2 class="text-2xl font-semibold text-gray-900">PayPal Keys</h2>
                    <button id="close-merchant-keys-modal" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <!-- Modal Content -->
                <div class="p-6">
                    <!-- PAYPAL FIELDS -->
                    <div id="paypal-fields" class="space-y-4">
                        <div>
                            <label for="paypal-client-id" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-user text-blue-500 mr-2"></i>PayPal Client ID
                            </label>
                            <div class="relative">
                                <input type="password" id="paypal-client-id"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 pr-10"
                                    placeholder="Your PayPal Client ID" value="">
                                <button type="button" id="toggle-paypal-id"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                    <i class="fas fa-eye text-gray-400 hover:text-gray-600"></i>
                                </button>
                            </div>
                        </div>
                        <div>
                            <label for="paypal-client-secret" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-lock text-blue-500 mr-2"></i>PayPal Client Secret
                            </label>
                            <div class="relative">
                                <input type="password" id="paypal-client-secret"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 pr-10"
                                    placeholder="Your PayPal Client Secret" value="">
                                <button type="button" id="toggle-paypal-secret"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                    <i class="fas fa-eye text-gray-400 hover:text-gray-600"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex justify-end space-x-3 mt-6 pt-4 border-t border-gray-200">
                        <button id="cancel-merchant-keys"
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                            Cancel
                        </button>
                        <button id="save-merchant-keys"
                            class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-save mr-2"></i>Save Keys
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script>
        // Supported Currencies
        const paypalCurrencies = [{
                code: 'USD',
                name: 'US Dollar',
                symbol: '$'
            },
            {
                code: 'EUR',
                name: 'Euro',
                symbol: '€'
            },
            {
                code: 'GBP',
                name: 'British Pound',
                symbol: '£'
            },
            {
                code: 'CAD',
                name: 'Canadian Dollar',
                symbol: 'C$'
            },
            {
                code: 'AUD',
                name: 'Australian Dollar',
                symbol: 'A$'
            },
            {
                code: 'JPY',
                name: 'Japanese Yen',
                symbol: '¥'
            },
            {
                code: 'CHF',
                name: 'Swiss Franc',
                symbol: 'CHF'
            },
            {
                code: 'SEK',
                name: 'Swedish Krona',
                symbol: 'kr'
            },
            {
                code: 'NOK',
                name: 'Norwegian Krone',
                symbol: 'kr'
            },
            {
                code: 'DKK',
                name: 'Danish Krone',
                symbol: 'kr'
            },
            {
                code: 'PLN',
                name: 'Polish Zloty',
                symbol: 'zł'
            },
            {
                code: 'CZK',
                name: 'Czech Koruna',
                symbol: 'Kč'
            },
            {
                code: 'HUF',
                name: 'Hungarian Forint',
                symbol: 'Ft'
            },
            {
                code: 'ILS',
                name: 'Israeli Shekel',
                symbol: '₪'
            },
            {
                code: 'MXN',
                name: 'Mexican Peso',
                symbol: '$'
            },
            {
                code: 'BRL',
                name: 'Brazilian Real',
                symbol: 'R$'
            },
            {
                code: 'MYR',
                name: 'Malaysian Ringgit',
                symbol: 'RM'
            },
            {
                code: 'PHP',
                name: 'Philippine Peso',
                symbol: '₱'
            },
            {
                code: 'TWD',
                name: 'Taiwan Dollar',
                symbol: 'NT$'
            },
            {
                code: 'THB',
                name: 'Thai Baht',
                symbol: '฿'
            },
            {
                code: 'SGD',
                name: 'Singapore Dollar',
                symbol: 'S$'
            },
            {
                code: 'NZD',
                name: 'New Zealand Dollar',
                symbol: 'NZ$'
            }
        ];

        let selectedCurrency = null;
        let isLinkGenerated = false;

        // Initialize the application
        document.addEventListener('DOMContentLoaded', function() {
            loadCurrencyOptions();
            setupEventListeners();
        });

        function loadCurrencyOptions() {
            const currencyList = document.getElementById('currencyList');
            currencyList.innerHTML = '';

            paypalCurrencies.forEach(currency => {
                const option = document.createElement('div');
                option.className = 'px-4 py-2 hover:bg-blue-50 cursor-pointer flex items-center justify-between';
                option.innerHTML = `
                    <div class="flex items-center">
                        <span class="font-medium mr-2">${currency.code}</span>
                        <span class="text-sm text-gray-500">${currency.name}</span>
                    </div>
                    <span class="text-lg">${currency.symbol}</span>
                `;
                option.addEventListener('click', () => selectCurrency(currency));
                currencyList.appendChild(option);
            });
        }

        function setupEventListeners() {
            // Currency dropdown
            document.getElementById('currencyButton').addEventListener('click', toggleDropdown);

            // Currency search
            document.getElementById('currencySearch').addEventListener('input', (e) => {
                searchCurrencies(e.target.value);
            });

            // Form submission
            document.getElementById('paypalForm').addEventListener('submit', function(e) {
                e.preventDefault();
                handleFormSubmit();
            });

            // Copy button
            document.getElementById('copyBtn').addEventListener('click', copyPaymentLink);

            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!e.target.closest('#currencyButton') && !e.target.closest('#currencyDropdown')) {
                    closeDropdown();
                }
            });
        }

        function toggleDropdown() {
            const dropdown = document.getElementById('currencyDropdown');
            dropdown.classList.toggle('hidden');
        }

        function closeDropdown() {
            document.getElementById('currencyDropdown').classList.add('hidden');
        }

        function selectCurrency(currency) {
            selectedCurrency = currency;
            const currencyText = document.getElementById('currencyText');
            currencyText.innerHTML = `
                <span class="font-medium">${currency.code}</span> - 
                <span class="text-sm">${currency.name}</span>
                <span class="ml-2">${currency.symbol}</span>
            `;
            currencyText.classList.remove('text-gray-500');
            currencyText.classList.add('text-gray-900');
            updatePriceSymbol(currency.symbol);
            closeDropdown();
        }

        function updatePriceSymbol(symbol) {
            document.querySelector('#price').previousElementSibling.textContent = symbol;
        }

        function searchCurrencies(searchText) {
            const currencyList = document.getElementById('currencyList');
            currencyList.innerHTML = '';

            const filtered = paypalCurrencies.filter(currency =>
                currency.code.toLowerCase().includes(searchText.toLowerCase()) ||
                currency.name.toLowerCase().includes(searchText.toLowerCase())
            );

            filtered.forEach(currency => {
                const option = document.createElement('div');
                option.className = 'px-4 py-2 hover:bg-blue-50 cursor-pointer flex items-center justify-between';
                option.innerHTML = `
                    <div class="flex items-center">
                        <span class="font-medium mr-2">${currency.code}</span>
                        <span class="text-sm text-gray-500">${currency.name}</span>
                    </div>
                    <span class="text-lg">${currency.symbol}</span>
                `;
                option.addEventListener('click', () => selectCurrency(currency));
                currencyList.appendChild(option);
            });
        }

        function handleFormSubmit() {
            const productName = document.getElementById('productName').value.trim();
            const price = document.getElementById('price').value;
            const account = document.getElementById('account').value;


            // Validate inputs
            if (!productName) {
                showError('Please enter a product name');
                return;
            }

            if (productName.length < 3) {
                showError('Product name must be at least 3 characters');
                return;
            }

            if (!price || parseFloat(price) < 0.01) {
                showError('Please enter a valid price (minimum $0.01)');
                return;
            }

            if (!selectedCurrency) {
                showError('Please select a currency');
                return;
            }

            if (isLinkGenerated) {
                askForConfirmation();
            } else {
                generatePayPalLink(productName, price);
            }
        }

        function generatePayPalLink(productName, price) {
            const generateBtn = document.getElementById('generateBtn');
                const account = document.getElementById('account').value;
            generateBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Generating...';
            generateBtn.disabled = true;

            fetch('paypal_payment.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        product_name: productName,
                        price: price,
                        currency: selectedCurrency.code,
                        account: account
                    })
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.payment_link) {
                        document.getElementById('generatedLink').value = data.payment_link;
                        document.getElementById('linkSection').classList.remove('hidden');
                        isLinkGenerated = true;
                        showSuccess('Payment link generated!');
                        copyPaymentLink();
                    } else if (data.error) {
                        throw new Error(data.error);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showError(error.message || 'Failed to generate payment link');
                })
                .finally(() => {
                    generateBtn.innerHTML = '<i class="fas fa-link mr-2"></i>Generate Payment Link';
                    generateBtn.disabled = false;
                });
        }

        function resetForm() {
            document.getElementById('productName').value = '';
            document.getElementById('price').value = '';
            document.getElementById('currencySearch').value = '';
            document.getElementById('linkSection').classList.add('hidden');

            selectedCurrency = null;
            const currencyText = document.getElementById('currencyText');
            currencyText.textContent = 'Select Currency';
            currencyText.classList.remove('text-gray-900');
            currencyText.classList.add('text-gray-500');
            updatePriceSymbol('$');

            isLinkGenerated = false;
            loadCurrencyOptions();
        }

        function copyPaymentLink() {
            const linkInput = document.getElementById('generatedLink');
            linkInput.select();
            document.execCommand('copy');

            const copyBtn = document.getElementById('copyBtn');
            const originalHTML = copyBtn.innerHTML;
            copyBtn.innerHTML = '<i class="fas fa-check"></i>';
            copyBtn.classList.add('bg-green-700');

            setTimeout(() => {
                copyBtn.innerHTML = originalHTML;
                copyBtn.classList.remove('bg-green-700');
            }, 1000);

            showToast('Link copied to clipboard!');
        }

        // Alert functions
        function showError(message) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: message,
                confirmButtonColor: '#3B82F6'
            });
        }

        function showSuccess(message) {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: message,
                confirmButtonColor: '#10B981',
                timer: 2000
            });
        }

        function showToast(message) {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: message,
                showConfirmButton: false,
                timer: 2000
            });
        }

        function askForConfirmation() {
            Swal.fire({
                title: 'Generate new link?',
                text: 'This will reset the current form',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3B82F6',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Yes, reset'
            }).then((result) => {
                if (result.isConfirmed) {
                    resetForm();
                }
            });
        }
    </script>
    <script>
        // OPEN MODAL
        document.getElementById('merchant-keys-btn').addEventListener('click', function() {
            const modal = document.getElementById('merchant-keys-modal-backdrop');
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';

            // Fetch PayPal keys from backend
            fetch('<?php echo $url ?>/get-payment-keys.php')
                .then(response => response.json())
                .then(data => {
                    if (data.paypal) {
                        document.getElementById('paypal-client-id').value = data.paypal.client_id || '';
                        document.getElementById('paypal-client-secret').value = data.paypal.client_secret || '';
                    }
                })
                .catch(error => {
                    console.error('Error fetching payment keys:', error);
                });
        });

        // CLOSE MODAL
        function closeMerchantKeysModal() {
            document.getElementById('merchant-keys-modal-backdrop').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        document.getElementById('close-merchant-keys-modal').addEventListener('click', closeMerchantKeysModal);
        document.getElementById('cancel-merchant-keys').addEventListener('click', closeMerchantKeysModal);

        // Close on backdrop click
        document.getElementById('merchant-keys-modal-backdrop').addEventListener('click', function(e) {
            if (e.target === this) {
                closeMerchantKeysModal();
            }
        });

        // TOGGLE PASSWORD VISIBILITY
        function setupPasswordToggle(toggleId, inputId) {
            document.getElementById(toggleId).addEventListener('click', function() {
                const input = document.getElementById(inputId);
                const icon = this.querySelector('i');

                if (input.type === 'password') {
                    input.type = 'text';
                    icon.className = 'fas fa-eye-slash text-gray-400 hover:text-gray-600';
                } else {
                    input.type = 'password';
                    icon.className = 'fas fa-eye text-gray-400 hover:text-gray-600';
                }
            });
        }

        setupPasswordToggle('toggle-paypal-id', 'paypal-client-id');
        setupPasswordToggle('toggle-paypal-secret', 'paypal-client-secret');

        // SAVE PAYPAL KEYS
        document.getElementById('save-merchant-keys').addEventListener('click', function() {
            const clientId = document.getElementById('paypal-client-id').value.trim();
            const clientSecret = document.getElementById('paypal-client-secret').value.trim();

            if (!clientId || !clientSecret) {
                Swal.fire('Error', 'Please enter both PayPal Client ID and Secret.', 'error');
                return;
            }

            const payload = {
                type: 'paypal',
                client_id: clientId,
                client_secret: clientSecret
            };

            fetch('<?php echo $url ?>/update-payment-keys.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(payload)
                })
                .then(res => res.json())
                .then(response => {
                    if (response.status === 'success') {
                        Swal.fire('Success!', response.message, 'success');
                        closeMerchantKeysModal();
                    } else {
                        Swal.fire('Error', response.message || 'Failed to update keys.', 'error');
                    }
                })
                .catch(err => {
                    console.error(err);
                    Swal.fire('Error', 'Something went wrong.', 'error');
                });
        });
    </script>

</body>

</html>