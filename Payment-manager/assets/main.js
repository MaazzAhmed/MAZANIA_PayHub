//File Uploading loadless for navbar
const updateBtn = document.getElementById("update-logo-btn");
const fileInput = document.getElementById("logo-input");
const logo = document.getElementById("main-logo");

const savedLogo = localStorage.getItem("uploadedLogo");
if (savedLogo) {
  logo.src = savedLogo;
}

updateBtn.addEventListener("click", () => {
  fileInput.click();
});

fileInput.addEventListener("change", (e) => {
  const file = e.target.files[0];
  if (file) {
    const reader = new FileReader();
    reader.onload = function (event) {
      const base64Image = event.target.result;
      logo.src = base64Image; // Preview image
      localStorage.setItem("uploadedLogo", base64Image); 
    };
    reader.readAsDataURL(file);
  }
});


 // REGISTER MODAL
    const registerBtn = document.getElementById('register-btn');
    const modalBackdrop = document.getElementById('modal-backdrop');
    const modalContainer = document.getElementById('modal-container');
    const closeModal = document.getElementById('close-modal');
    const cancelBtn = document.getElementById('cancel-btn');
    const credentialsForm = document.getElementById('credentials-form');
    const moduleTypeSelect = document.getElementById('module-type');
    const registerStripeFields = document.getElementById('register-stripe-fields');
    const registerPaypalFields = document.getElementById('register-paypal-fields');

    // Ensure modal is hidden on page load
    modalBackdrop.classList.add('hidden');

    function openModal() {
      modalBackdrop.classList.remove('hidden');
      modalContainer.classList.add('modal-enter');
      document.body.style.overflow = 'hidden';
    }

    function closeModalFunc() {
      modalContainer.classList.remove('modal-enter');
      modalContainer.classList.add('modal-exit');
      setTimeout(() => {
        modalBackdrop.classList.add('hidden');
        modalContainer.classList.remove('modal-exit');
        document.body.style.overflow = 'auto';
        resetForm();
      }, 300);
    }

    function resetForm() {
      credentialsForm.reset();
      registerStripeFields.classList.add('hidden');
      registerPaypalFields.classList.add('hidden');
    }

    // Show/hide fields based on module type selection
    moduleTypeSelect.addEventListener('change', function() {
      const selectedType = this.value;
      
      if (selectedType === 'stripe') {
        registerStripeFields.classList.remove('hidden');
        registerPaypalFields.classList.add('hidden');
      } else if (selectedType === 'paypal') {
        registerPaypalFields.classList.remove('hidden');
        registerStripeFields.classList.add('hidden');
      } else {
        registerStripeFields.classList.add('hidden');
        registerPaypalFields.classList.add('hidden');
      }
    });

    registerBtn.addEventListener('click', function(e) {
      e.preventDefault();
      e.stopPropagation();
      openModal();
    });

    closeModal.addEventListener('click', closeModalFunc);
    cancelBtn.addEventListener('click', closeModalFunc);

    modalBackdrop.addEventListener('click', function(e) {
      if (e.target === modalBackdrop) {
        closeModalFunc();
      }
    });

    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && !modalBackdrop.classList.contains('hidden')) {
        closeModalFunc();
      }
    });

    credentialsForm.addEventListener('submit', function(e) {
      e.preventDefault();
      const formData = new FormData(credentialsForm);
      const data = {
        moduleName: formData.get('moduleName'),
        moduleType: formData.get('moduleType'),
        moduleLink: formData.get('moduleLink')
      };

      if (data.moduleType === 'stripe') {
        data.stripeSecret = formData.get('stripeSecret');
      } else if (data.moduleType === 'paypal') {
        data.paypalClientId = formData.get('paypalClientId');
        data.paypalSecret = formData.get('paypalSecret');
      }

      console.log('Form submitted:', data);
      Swal.fire({
        title: 'Success!',
        text: 'Payment module registered successfully!',
        icon: 'success',
        confirmButtonColor: '#3B82F6'
      });
      closeModalFunc();
    });


   // CREDENTIALS MODAL
    const credentialsButtons = document.querySelectorAll('.credentials-btn');
    const credentialsModalBackdrop = document.getElementById('credentials-modal-backdrop');
    const credentialsModalContainer = document.getElementById('credentials-modal-container');
    const closeCredentialsModal = document.getElementById('close-credentials-modal');
    const closeCredentialsBtn = document.getElementById('close-credentials-btn');
    const decryptBtn = document.getElementById('decrypt-btn');
    
    const modalKey = document.getElementById('modal-key');
    const modalUsername = document.getElementById('modal-username');
    const modalPassword = document.getElementById('modal-password');

    let currentCredentials = {};
    let isDecrypted = false;

    function openCredentialsModal() {
      credentialsModalBackdrop.classList.remove('hidden');
      credentialsModalContainer.classList.add('modal-enter');
      document.body.style.overflow = 'hidden';
    }

    function closeCredentialsModalFunc() {
      credentialsModalContainer.classList.remove('modal-enter');
      credentialsModalContainer.classList.add('modal-exit');
      setTimeout(() => {
        credentialsModalBackdrop.classList.add('hidden');
        credentialsModalContainer.classList.remove('modal-exit');
        document.body.style.overflow = 'auto';
        // Reset to encrypted state
        isDecrypted = false;
        modalKey.textContent = '••••••••••••';
        modalUsername.textContent = '••••••••••••';
        modalPassword.textContent = '••••••••••••';
        decryptBtn.textContent = 'Decrypt Credentials';
      }, 300);
    }

    // Credentials button click events
    credentialsButtons.forEach(btn => {
      btn.addEventListener('click', function() {
        currentCredentials = {
          key: this.getAttribute('data-key'),
          username: this.getAttribute('data-username'),
          password: this.getAttribute('data-password')
        };
        
        // Set modal data to encrypted initially
        modalKey.textContent = '••••••••••••';
        modalUsername.textContent = '••••••••••••';
        modalPassword.textContent = '••••••••••••';
        
        // Reset decrypt state
        isDecrypted = false;
        decryptBtn.textContent = 'Decrypt Credentials';
        
        openCredentialsModal();
      });
    });

    // Decrypt functionality
    decryptBtn.addEventListener('click', function() {
      if (!isDecrypted) {
        // Decrypt - show actual values
        modalKey.textContent = currentCredentials.key;
        modalUsername.textContent = currentCredentials.username;
        modalPassword.textContent = currentCredentials.password;
        this.textContent = 'Encrypt Credentials';
        isDecrypted = true;
      } else {
        // Encrypt - hide values
        modalKey.textContent = '••••••••••••';
        modalUsername.textContent = '••••••••••••';
        modalPassword.textContent = '••••••••••••';
        this.textContent = 'Decrypt Credentials';
        isDecrypted = false;
      }
    });

    // Close credentials modal events
    closeCredentialsModal.addEventListener('click', closeCredentialsModalFunc);
    closeCredentialsBtn.addEventListener('click', closeCredentialsModalFunc);

    credentialsModalBackdrop.addEventListener('click', function(e) {
      if (e.target === credentialsModalBackdrop) {
        closeCredentialsModalFunc();
      }
    });


    // EDIT MODAL
    const editButtons = document.querySelectorAll('.edit-btn');
    const editModalBackdrop = document.getElementById('edit-modal-backdrop');
    const editModalContainer = document.getElementById('edit-modal-container');
    const closeEditModal = document.getElementById('close-edit-modal');
    const cancelEditBtn = document.getElementById('cancel-edit-btn');
    const editForm = document.getElementById('edit-form');
    
    const editName = document.getElementById('edit-name');
    const editPaymentLink = document.getElementById('edit-payment-link');
    const editAdminLink = document.getElementById('edit-admin-link');
    const stripeFields = document.getElementById('stripe-fields');
    const paypalFields = document.getElementById('paypal-fields');
    const editStripeSecret = document.getElementById('edit-stripe-secret');
    const editPaypalClientId = document.getElementById('edit-paypal-client-id');
    const editPaypalSecret = document.getElementById('edit-paypal-secret');

    function openEditModal() {
      editModalBackdrop.classList.remove('hidden');
      editModalContainer.classList.add('modal-enter');
      document.body.style.overflow = 'hidden';
    }

    function closeEditModalFunc() {
      editModalContainer.classList.remove('modal-enter');
      editModalContainer.classList.add('modal-exit');
      setTimeout(() => {
        editModalBackdrop.classList.add('hidden');
        editModalContainer.classList.remove('modal-exit');
        document.body.style.overflow = 'auto';
        editForm.reset();
        stripeFields.classList.add('hidden');
        paypalFields.classList.add('hidden');
      }, 300);
    }

    editButtons.forEach(btn => {
      btn.addEventListener('click', function() {
        const name = this.getAttribute('data-name');
        const paymentLink = this.getAttribute('data-payment-link');
        const adminLink = this.getAttribute('data-admin-link');
        const source = this.getAttribute('data-source');
        
        editName.value = name;
        editPaymentLink.value = paymentLink;
        editAdminLink.value = adminLink;
        
        // Show appropriate fields based on payment source
        if (source === 'stripe') {
          stripeFields.classList.remove('hidden');
          paypalFields.classList.add('hidden');
          editStripeSecret.value = this.getAttribute('data-secret');
        } else if (source === 'paypal') {
          paypalFields.classList.remove('hidden');
          stripeFields.classList.add('hidden');
          editPaypalClientId.value = this.getAttribute('data-client-id');
          editPaypalSecret.value = this.getAttribute('data-client-secret');
        }
        
        openEditModal();
      });
    });

    closeEditModal.addEventListener('click', closeEditModalFunc);
    cancelEditBtn.addEventListener('click', closeEditModalFunc);

    editModalBackdrop.addEventListener('click', function(e) {
      if (e.target === editModalBackdrop) {
        closeEditModalFunc();
      }
    });

    editForm.addEventListener('submit', function(e) {
      e.preventDefault();
      Swal.fire({
        title: 'Success!',
        text: 'Account updated successfully!',
        icon: 'success',
        confirmButtonColor: '#10B981'
      });
      closeEditModalFunc();
    });


    // DELETE FUNCTIONALITY WITH SWEETALERT2
    const deleteButtons = document.querySelectorAll('.delete-btn');

    deleteButtons.forEach(btn => {
      btn.addEventListener('click', function() {
        const accountName = this.getAttribute('data-account');
        
        Swal.fire({
          title: 'Are you sure?',
          text: `You want to delete "${accountName}"? This action cannot be undone!`,
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#EF4444',
          cancelButtonColor: '#6B7280',
          confirmButtonText: 'Yes, delete it!',
          cancelButtonText: 'Cancel'
        }).then((result) => {
          if (result.isConfirmed) {
            const accountCard = this.closest('.account-card');
            accountCard.remove();
            
            const totalElement = document.querySelector('.text-2xl.font-bold.text-gray-900');
            const currentTotal = parseInt(totalElement.textContent);
            totalElement.textContent = currentTotal - 1;
            
            Swal.fire({
              title: 'Deleted!',
              text: `${accountName} has been deleted.`,
              icon: 'success',
              confirmButtonColor: '#3B82F6'
            });
          }
        });
      });
    });


// Payment Links Tab Functionality
document.addEventListener('DOMContentLoaded', function() {
  const paymentTabs = document.querySelectorAll('.payment-tab');
  const paymentRows = document.querySelectorAll('.payment-link-row');
  const copyButtons = document.querySelectorAll('.copy-link-btn');
  const searchInput = document.getElementById('search-input');
  const entriesSelect = document.getElementById('entries-select');
  
  // Tab switching functionality
  paymentTabs.forEach(tab => {
    tab.addEventListener('click', function() {
      const targetAccount = this.getAttribute('data-account');
      
      // Update tab styles
      paymentTabs.forEach(t => {
        t.classList.remove('active', 'bg-blue-600', 'text-white');
        t.classList.add('bg-gray-200', 'text-gray-700');
      });
      this.classList.add('active', 'bg-blue-600', 'text-white');
      this.classList.remove('bg-gray-200', 'text-gray-700');
      
      // Show/hide corresponding rows
      paymentRows.forEach(row => {
        if (row.getAttribute('data-account') === targetAccount) {
          row.classList.remove('hidden');
        } else {
          row.classList.add('hidden');
        }
      });
      
      // Update table info
      updateTableInfo();
    });
  });
  
  // Copy link functionality
  copyButtons.forEach(btn => {
    btn.addEventListener('click', function() {
      const link = this.getAttribute('data-link');
      
      // Copy to clipboard
      navigator.clipboard.writeText(link).then(() => {
        // Visual feedback
        const originalIcon = this.innerHTML;
        this.innerHTML = '<i class="fa-solid fa-check text-green-600 text-xs"></i>';
        
        // Show success message
        if (typeof Swal !== 'undefined') {
          Swal.fire({
            title: 'Copied!',
            text: 'Link copied to clipboard',
            icon: 'success',
            timer: 1500,
            showConfirmButton: false,
            toast: true,
            position: 'top-end'
          });
        }
        
        // Reset icon after 2 seconds
        setTimeout(() => {
          this.innerHTML = originalIcon;
        }, 2000);
      }).catch(err => {
        console.error('Failed to copy: ', err);
        // Fallback for older browsers
        const textArea = document.createElement('textarea');
        textArea.value = link;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
        
        if (typeof Swal !== 'undefined') {
          Swal.fire({
            title: 'Copied!',
            text: 'Link copied to clipboard',
            icon: 'success',
            timer: 1500,
            showConfirmButton: false,
            toast: true,
            position: 'top-end'
          });
        }
      });
    });
  });
  
  // Search functionality
  if (searchInput) {
    searchInput.addEventListener('input', function() {
      const searchTerm = this.value.toLowerCase();
      const activeAccount = document.querySelector('.payment-tab.active').getAttribute('data-account');
      
      paymentRows.forEach(row => {
        if (row.getAttribute('data-account') === activeAccount) {
          const text = row.textContent.toLowerCase();
          if (text.includes(searchTerm)) {
            row.classList.remove('hidden');
          } else {
            row.classList.add('hidden');
          }
        }
      });
      
      updateTableInfo();
    });
  }
  
  // Entries per page functionality
  if (entriesSelect) {
    entriesSelect.addEventListener('change', function() {
      updateTableInfo();
    });
  }
  

  
  // Update table info function
  function updateTableInfo() {
    const activeAccount = document.querySelector('.payment-tab.active').getAttribute('data-account');
    const visibleRows = document.querySelectorAll(`.payment-link-row[data-account="${activeAccount}"]:not(.hidden)`);
    const totalRows = document.querySelectorAll(`.payment-link-row[data-account="${activeAccount}"]`);
    
    const showingStart = document.getElementById('showing-start');
    const showingEnd = document.getElementById('showing-end');
    const totalEntries = document.getElementById('total-entries');
    
    if (showingStart) showingStart.textContent = visibleRows.length > 0 ? '1' : '0';
    if (showingEnd) showingEnd.textContent = visibleRows.length;
    if (totalEntries) totalEntries.textContent = totalRows.length;
  }
  
  // Initialize table info
  updateTableInfo();
});




