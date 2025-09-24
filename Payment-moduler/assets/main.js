// File Uploading loadless for navbar
const updateBtn = document.getElementById("update-logo-btn")
const fileInput = document.getElementById("logo-input")
const logo = document.getElementById("main-logo")

const savedLogo = localStorage.getItem("uploadedLogo")
if (savedLogo) {
  logo.src = savedLogo
}

updateBtn.addEventListener("click", () => {
  fileInput.click()
})

fileInput.addEventListener("change", (e) => {
  const file = e.target.files[0]
  if (file) {
    const reader = new FileReader()
    reader.onload = (event) => {
      const base64Image = event.target.result
      logo.src = base64Image // Preview image
      localStorage.setItem("uploadedLogo", base64Image)
    }
    reader.readAsDataURL(file)
  }
})

// REGISTER MODAL
const registerBtn = document.getElementById("register-btn")
const modalBackdrop = document.getElementById("modal-backdrop")
const modalContainer = document.getElementById("modal-container")
const closeModal = document.getElementById("close-modal")
const cancelBtn = document.getElementById("cancel-btn")
const credentialsForm = document.getElementById("credentials-form")
const moduleTypeSelect = document.getElementById("module-type")
const registerStripeFields = document.getElementById("register-stripe-fields")
const registerPaypalFields = document.getElementById("register-paypal-fields")

// Ensure modal is hidden on page load
modalBackdrop.classList.add("hidden")

function openModal() {
  modalBackdrop.classList.remove("hidden")
  modalContainer.classList.add("modal-enter")
  document.body.style.overflow = "hidden"
}

function closeModalFunc() {
  modalContainer.classList.remove("modal-enter")
  modalContainer.classList.add("modal-exit")
  setTimeout(() => {
    modalBackdrop.classList.add("hidden")
    modalContainer.classList.remove("modal-exit")
    document.body.style.overflow = "auto"
    resetForm()
  }, 300)
}

function resetForm() {
  credentialsForm.reset()
  registerStripeFields.classList.add("hidden")
  registerPaypalFields.classList.add("hidden")
}

// Show/hide fields based on module type selection
moduleTypeSelect.addEventListener("change", function () {
  const selectedType = this.value

  if (selectedType === "stripe") {
    registerStripeFields.classList.remove("hidden")
    registerPaypalFields.classList.add("hidden")
  } else if (selectedType === "paypal") {
    registerPaypalFields.classList.remove("hidden")
    registerStripeFields.classList.add("hidden")
  } else {
    registerStripeFields.classList.add("hidden")
    registerPaypalFields.classList.add("hidden")
  }
})

registerBtn.addEventListener("click", (e) => {
  e.preventDefault()
  e.stopPropagation()
  openModal()
})

closeModal.addEventListener("click", closeModalFunc)
cancelBtn.addEventListener("click", closeModalFunc)

modalBackdrop.addEventListener("click", (e) => {
  if (e.target === modalBackdrop) {
    closeModalFunc()
  }
})

document.addEventListener("keydown", (e) => {
  if (e.key === "Escape" && !modalBackdrop.classList.contains("hidden")) {
    closeModalFunc()
  }
})

credentialsForm.addEventListener("submit", async (e) => {
  e.preventDefault()

  // Get form data
  const formData = {
    name: document.getElementById("module-name").value,
    type: document.getElementById("module-type").value,
    link: document.getElementById("module-link").value,
  }

  try {
    const response = await fetch("backend/register_payment.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify(formData),
    })

    const result = await response.json()

    if (result.success) {
      window.Swal.fire({
        title: "Success!",
        text: result.message,
        icon: "success",
        confirmButtonColor: "#3B82F6",
      }).then(() => {
        location.reload() // Refresh to show the new module
      })
    } else {
      // Show validation errors if they exist
      const errorMessage = result.errors ? result.errors.join("<br>") : result.message || "Failed to register payment"
      window.Swal.fire({
        title: "Error!",
        html: errorMessage,
        icon: "error",
        confirmButtonColor: "#3B82F6",
      })
    }
  } catch (error) {
    window.Swal.fire({
      title: "Error!",
      text: error.message || "Failed to register payment",
      icon: "error",
      confirmButtonColor: "#3B82F6",
    })
  }
})

// EDIT FUNCTIONALITY
const editButtons = document.querySelectorAll(".edit-btn")
const editModalBackdrop = document.getElementById("edit-modal-backdrop")
const editModalContainer = document.getElementById("edit-modal-container")
const closeEditModal = document.getElementById("close-edit-modal")
const cancelEditBtn = document.getElementById("cancel-edit-btn")
const editForm = document.getElementById("edit-form")
const editName = document.getElementById("edit-name")
const editPaymentLink = document.getElementById("edit-payment-link")
let currentEditIndex = null

// Modal functions
function openEditModal() {
  editModalBackdrop.classList.remove("hidden")
  editModalContainer.classList.add("modal-enter")
  document.body.style.overflow = "hidden"
}

function closeEditModalFunc() {
  editModalContainer.classList.remove("modal-enter")
  editModalContainer.classList.add("modal-exit")
  setTimeout(() => {
    editModalBackdrop.classList.add("hidden")
    editModalContainer.classList.remove("modal-exit")
    document.body.style.overflow = "auto"
    editForm.reset()
    currentEditIndex = null
  }, 300)
}

// Edit button click handler
editButtons.forEach((btn) => {
  btn.addEventListener("click", function () {
    currentEditIndex = this.getAttribute("data-index")
    const name = this.getAttribute("data-name")
    const paymentLink = this.getAttribute("data-payment-link")
    const source = this.getAttribute("data-source")

    // Load additional data from JSON
    fetch("backend/get_account.php?index=" + currentEditIndex)
      .then((response) => response.json())
      .then((data) => {
        editName.value = data.name
        editPaymentLink.value = data.link

        // Open modal after data is loaded
        openEditModal()
      })
      .catch((error) => {
        console.error("Error loading account data:", error)
        // Fallback to basic data if fetch fails
        editName.value = name
        editPaymentLink.value = paymentLink
        openEditModal()
      })
  })
})

// Form submission
editForm.addEventListener("submit", (e) => {
  e.preventDefault()

  const formData = {
    index: currentEditIndex,
    name: editName.value,
    link: editPaymentLink.value,
  }

  fetch("backend/update_account.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
    },
    body: JSON.stringify(formData),
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        window.Swal.fire({
          title: "Success!",
          text: "Account updated successfully!",
          icon: "success",
          confirmButtonColor: "#10B981",
          timer: 1500,
          timerProgressBar: true,
        }).then(() => {
          window.location.reload()
        })
      } else {
        window.Swal.fire("Error", data.message || "Failed to update account", "error")
      }
    })
    .catch((error) => {
      window.Swal.fire("Error", "Network error occurred", "error")
    })

  closeEditModalFunc()
})

// Modal event listeners
closeEditModal.addEventListener("click", closeEditModalFunc)
cancelEditBtn.addEventListener("click", closeEditModalFunc)

editModalBackdrop.addEventListener("click", (e) => {
  if (e.target === editModalBackdrop) {
    closeEditModalFunc()
  }
})

// DELETE FUNCTIONALITY

// Delete function
function deleteAccount(accountIndex, accountName) {
  // Swal modal with input field for delete key
  window.Swal.fire({
    title: "Enter Delete Key",
    text: `To delete "${accountName}", please enter the confirmation key.`,
    input: "password",
    inputPlaceholder: "Enter delete key",
    showCancelButton: true,
    confirmButtonText: "Confirm Delete",
    confirmButtonColor: "#d33",
    cancelButtonColor: "#3085d6",
    preConfirm: (deleteKey) => {
      if (!deleteKey) {
        window.Swal.showValidationMessage("Delete key is required!");
        return false;
      }

      // Send delete request to server with the key
      return fetch("backend/delete-module.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded",
        },
        body: `index=${accountIndex}&delete_key=${encodeURIComponent(deleteKey)}`,
      })
        .then((response) => response.json())
        .catch(() => {
          window.Swal.showValidationMessage("Network error occurred");
        });
    },
  }).then((result) => {
    if (result.isConfirmed) {
      const data = result.value;

      if (data && data.success) {
        window.Swal.fire({
          title: "Deleted!",
          text: `"${accountName}" has been deleted successfully.`,
          icon: "success",
          confirmButtonColor: "#3B82F6",
          timer: 1500,
          timerProgressBar: true,
        }).then(() => {
          window.location.reload();
        });
      } else {
        window.Swal.fire("Error", data?.message || "Invalid delete key", "error");
      }
    }
  });
}

// Add event listeners for delete buttons
document.addEventListener("DOMContentLoaded", () => {
  const deleteButtons = document.querySelectorAll(".delete-btn");
  deleteButtons.forEach((btn) => {
    btn.addEventListener("click", function () {
      const accountIndex = this.getAttribute("data-index");
      const accountName = this.getAttribute("data-name");

      // First warning modal before asking delete key
      window.Swal.fire({
        title: "Are you sure?",
        text: `You won't be able to revert this! This will delete "${accountName}".`,
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Yes, delete it!",
      }).then((result) => {
        if (result.isConfirmed) {
          // Call function that asks for delete key
          deleteAccount(accountIndex, accountName);
        }
      });
    });
  });
});


// Payment Links Tab Functionality
document.addEventListener("DOMContentLoaded", () => {
  const paymentTabs = document.querySelectorAll(".payment-tab")
  const paymentRows = document.querySelectorAll(".payment-link-row")
  const copyButtons = document.querySelectorAll(".copy-link-btn")
  const searchInput = document.getElementById("search-input")
  const entriesSelect = document.getElementById("entries-select")

  // Tab switching functionality
  paymentTabs.forEach((tab) => {
    tab.addEventListener("click", function () {
      const targetAccount = this.getAttribute("data-account")

      // Update tab styles
      paymentTabs.forEach((t) => {
        t.classList.remove("active", "bg-blue-600", "text-white")
        t.classList.add("bg-gray-200", "text-gray-700")
      })
      this.classList.add("active", "bg-blue-600", "text-white")
      this.classList.remove("bg-gray-200", "text-gray-700")

      // Show/hide corresponding rows
      paymentRows.forEach((row) => {
        if (row.getAttribute("data-account") === targetAccount) {
          row.classList.remove("hidden")
        } else {
          row.classList.add("hidden")
        }
      })

      // Update table info
      updateTableInfo()
    })
  })

  // Copy link functionality
  copyButtons.forEach((btn) => {
    btn.addEventListener("click", function () {
      const link = this.getAttribute("data-link")

      // Copy to clipboard
      navigator.clipboard
        .writeText(link)
        .then(() => {
          // Visual feedback
          const originalIcon = this.innerHTML
          this.innerHTML = '<i class="fa-solid fa-check text-green-600 text-xs"></i>'

          // Show success message
          if (typeof window.Swal !== "undefined") {
            window.Swal.fire({
              title: "Copied!",
              text: "Link copied to clipboard",
              icon: "success",
              timer: 1500,
              showConfirmButton: false,
              toast: true,
              position: "top-end",
            })
          }

          // Reset icon after 2 seconds
          setTimeout(() => {
            this.innerHTML = originalIcon
          }, 2000)
        })
        .catch((err) => {
          console.error("Failed to copy: ", err)
          // Fallback for older browsers
          const textArea = document.createElement("textarea")
          textArea.value = link
          document.body.appendChild(textArea)
          textArea.select()
          document.execCommand("copy")
          document.body.removeChild(textArea)

          if (typeof window.Swal !== "undefined") {
            window.Swal.fire({
              title: "Copied!",
              text: "Link copied to clipboard",
              icon: "success",
              timer: 1500,
              showConfirmButton: false,
              toast: true,
              position: "top-end",
            })
          }
        })
    })
  })

  // Search functionality
  if (searchInput) {
    searchInput.addEventListener("input", function () {
      const searchTerm = this.value.toLowerCase()
      const activeAccount = document.querySelector(".payment-tab.active").getAttribute("data-account")

      paymentRows.forEach((row) => {
        if (row.getAttribute("data-account") === activeAccount) {
          const text = row.textContent.toLowerCase()
          if (text.includes(searchTerm)) {
            row.classList.remove("hidden")
          } else {
            row.classList.add("hidden")
          }
        }
      })

      updateTableInfo()
    })
  }

  // Entries per page functionality
  if (entriesSelect) {
    entriesSelect.addEventListener("change", () => {
      updateTableInfo()
    })
  }

  // Update table info function
  function updateTableInfo() {
    const activeAccount = document.querySelector(".payment-tab.active").getAttribute("data-account")
    const visibleRows = document.querySelectorAll(`.payment-link-row[data-account="${activeAccount}"]:not(.hidden)`)
    const totalRows = document.querySelectorAll(`.payment-link-row[data-account="${activeAccount}"]`)

    const showingStart = document.getElementById("showing-start")
    const showingEnd = document.getElementById("showing-end")
    const totalEntries = document.getElementById("total-entries")

    if (showingStart) showingStart.textContent = visibleRows.length > 0 ? "1" : "0"
    if (showingEnd) showingEnd.textContent = visibleRows.length
    if (totalEntries) totalEntries.textContent = totalRows.length
  }

  // Initialize table info
  updateTableInfo()
})

// ==========================================
// UPDATE KEYS FUNCTIONALITY
// ==========================================

// FUNCTION: Close update keys modal
function closeUpdateKeysModal() {
  console.log("❌ CLOSING UPDATE KEYS MODAL")
  const modal = document.getElementById("update-keys-modal-backdrop")
  modal.classList.add("hidden")
  document.body.style.overflow = "auto" // Restore scrolling
}

// EVENT LISTENERS: Close modal handlers
document.getElementById("close-update-keys-modal").addEventListener("click", closeUpdateKeysModal)
document.getElementById("cancel-update-keys-btn").addEventListener("click", closeUpdateKeysModal)

// Close modal when clicking outside the modal content
document.getElementById("update-keys-modal-backdrop").addEventListener("click", function (e) {
  if (e.target === this) {
    // Checks if clicked directly on backdrop (not child elements)
    closeUpdateKeysModal()
  }
})

document.getElementById("update-keys-form").addEventListener("submit", async (e) => {
  e.preventDefault()

  console.log("💾 UPDATE KEYS FORM SUBMITTED")

  // Get form values
  const adminKey = document.getElementById("admin-key").value.trim()
  const userKey = document.getElementById("user-key").value.trim()

  console.log("📝 Form Data:", { adminKey, userKey })

  // Validate fields
  if (!adminKey || !userKey) {
    console.log("❌ VALIDATION FAILED - Missing fields")
    window.Swal.fire({
      title: "Error!",
      text: "Please fill in both Admin Key and User Key fields.",
      icon: "error",
      confirmButtonText: "OK",
    })
    return
  }

  try {
    console.log("🔄 PROCESSING KEY UPDATE...")

    const response = await fetch("backend/update_keys.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded",
      },
      body: `adminKey=${encodeURIComponent(adminKey)}&userKey=${encodeURIComponent(userKey)}`,
    })

    const result = await response.json()

    if (result.success) {
      window.Swal.fire({
        title: "Success!",
        text: result.message || "Admin and User keys have been updated successfully!",
        icon: "success",
        confirmButtonText: "OK",
      }).then(() => {
        console.log("✅ KEYS UPDATED SUCCESSFULLY")
        closeUpdateKeysModal()
      })
    } else {
      throw new Error(result.message || "Failed to update keys")
    }
  } catch (error) {
    console.error("❌ ERROR UPDATING KEYS:", error)
    window.Swal.fire({
      title: "Error!",
      text: error.message || "An error occurred while updating keys",
      icon: "error",
      confirmButtonText: "OK",
    })
  }
})

// Add this to load current keys when modal opens
document.getElementById("update-keys-btn").addEventListener("click", async () => {
  console.log("🔑 UPDATE KEYS BUTTON CLICKED - Opening modal")

  try {
    const response = await fetch("backend/update_keys.php")
    const keys = await response.json()

    document.getElementById("admin-key").value = keys.admin || ""
    document.getElementById("user-key").value = keys.user || ""
  } catch (error) {
    console.error("Error loading current keys:", error)
  }

  const modal = document.getElementById("update-keys-modal-backdrop")
  modal.classList.remove("hidden")
  document.body.style.overflow = "hidden"
})

// Declare Swal variable
const Swal = window.Swal
