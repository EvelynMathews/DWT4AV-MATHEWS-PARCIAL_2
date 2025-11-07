
document.addEventListener('DOMContentLoaded', function () {
  const mainImage = document.getElementById('mainProductImage');
  const thumbnails = document.querySelectorAll('.product-thumbnail');

  if (mainImage && thumbnails.length > 0) {
    thumbnails.forEach(thumbnail => {
      thumbnail.addEventListener('click', function () {
        thumbnails.forEach(thumb => thumb.classList.remove('active'));
        this.classList.add('active');

        const newImageSrc = this.getAttribute('data-main-image');
        const newImageAlt = this.getAttribute('alt');
        mainImage.src = newImageSrc;
        mainImage.alt = newImageAlt;
        mainImage.style.opacity = '0.7';
        setTimeout(() => {
          mainImage.style.opacity = '1';
        }, 150);
      });
    });
  }
});

function showSuccessPurchaseModal() {
  const modalHTML = `
    <div class="modal fade" id="successPurchaseModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content card-bg">
                <div class="modal-header border-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <div class="mb-4">
                        <i class="bi bi-cart-check-fill custom-text-primary custom-icon-large"></i>
                    </div>
                    <h2 class="mb-3 custom-text-primary">¡Compra Exitosa!</h2>
                    <p class="text-muted mb-4">Tu pedido ha sido procesado correctamente y está siendo preparado para el envío.</p>
                    
                    <div class="alert custom-alert mb-4">
                        <h3 class="alert-heading custom-text-primary">Detalles de tu compra</h3>
                        <p class="mb-1">N° de pedido: <span class="custom-bold">#247635</span></p>
                        <p class="mb-0">Fecha: <span class="custom-bold">05/09/2025</span></p>
                    </div>
                    
                    <p class="small text-muted mb-4">
                        Puedes ver el estado de tu pedido y hacer seguimiento desde tu perfil en cualquier momento.
                    </p>
                </div>
                <div class="modal-footer border-0 justify-content-center">
                    <button type="button" class="custom-btn btn-primary-custom" data-redirect="/">
                        <i class="bi bi-house me-2"></i>Volver al inicio
                    </button>
                    <button type="button" class="custom-btn btn-outline-custom" data-redirect="/profile">
                        <i class="bi bi-person me-2"></i>Ver mi perfil
                    </button>
                </div>
            </div>
        </div>
    </div>
    `;
  document.body.insertAdjacentHTML('beforeend', modalHTML);
  const modal = new bootstrap.Modal(document.getElementById('successPurchaseModal'));
  modal.show();
  const redirectButtons = document.querySelectorAll('#successPurchaseModal [data-redirect]');
  redirectButtons.forEach(button => {
    button.addEventListener('click', function () {
      window.location.href = this.dataset.redirect;
    });
  });

  document.getElementById('successPurchaseModal').addEventListener('hidden.bs.modal', function () {
    window.location.href = '/';
  });
}

function showContactNotification(message) {
  const notification = document.createElement('div');
  notification.className = 'alert alert-success position-fixed top-0 end-0 m-3';
  notification.style.zIndex = '1060';
  notification.style.transition = 'opacity 0.5s ease-in-out';
  notification.innerHTML = `
        <i class="bi bi-check-circle-fill me-2"></i>
        ${message}
    `;
  document.body.appendChild(notification);
  setTimeout(() => {
    notification.style.opacity = '0';
    setTimeout(() => notification.remove(), 500);
  }, 3000);
}

function initMultiViewCarousel() {
  const prevBtn = document.getElementById('prevBtn');
  const nextBtn = document.getElementById('nextBtn');
  const imageWrappers = document.querySelectorAll('.multi-view .image-wrapper');

  if (!prevBtn || !nextBtn || imageWrappers.length === 0) return;

  let currentActiveIndex = 1;

  function updateGallery() {
    imageWrappers.forEach((wrapper, index) => {
      const img = wrapper.querySelector('.gallery-img');
      wrapper.classList.add('d-none');
      img.classList.remove('active');
    });
    for (let i = -1; i <= 1; i++) {
      const imageIndex = (currentActiveIndex + i + imageWrappers.length) % imageWrappers.length;
      const wrapper = imageWrappers[imageIndex];
      const img = wrapper.querySelector('.gallery-img');
      wrapper.classList.remove('d-none');
      if (i === 0) {
        img.classList.add('active');
      }
    }
  }

  function nextImage() {
    currentActiveIndex = (currentActiveIndex + 1) % imageWrappers.length;
    updateGallery();
  }
  function prevImage() {
    currentActiveIndex = (currentActiveIndex - 1 + imageWrappers.length) % imageWrappers.length;
    updateGallery();
  }
  prevBtn.addEventListener('click', prevImage);
  nextBtn.addEventListener('click', nextImage);
  let autoAdvanceInterval = setInterval(nextImage, 4000);
  const carouselContainer = document.querySelector('.multi-view-carousel');
  if (carouselContainer) {
    carouselContainer.addEventListener('mouseenter', () => {
      clearInterval(autoAdvanceInterval);
    });
    carouselContainer.addEventListener('mouseleave', () => {
      autoAdvanceInterval = setInterval(nextImage, 4000);
    });
  }
  updateGallery();
}

document.addEventListener('DOMContentLoaded', function () {

  initMultiViewCarousel();
  const contactForm = document.querySelector('.contact-arch-form form');

  if (contactForm) {
    contactForm.addEventListener('submit', function (e) {
      e.preventDefault();
      showContactNotification('Formulario de contacto enviado con éxito. Te responderemos pronto.');
      contactForm.reset();
    });
  }

  const payButton = document.getElementById('payButton');
  const checkoutForm = document.getElementById('checkoutForm');

  if (payButton && checkoutForm) {

    payButton.addEventListener('click', function (e) {
      e.preventDefault();

      let isValid = true;
      const inputs = checkoutForm.querySelectorAll('input[required]');
      inputs.forEach(input => {
        if (!input.value.trim()) {
          isValid = false;
          input.classList.add('is-invalid');
        } else {
          input.classList.remove('is-invalid');
        }
      });

      if (isValid) {
        showSuccessPurchaseModal();
      } else {
        showContactNotification('Por favor, completa todos los campos requeridos.');
      }
    });
  }
});

function initModernismAnimation() {
  const elements = document.querySelectorAll('.modernism-image, .modernism-content, .modernism-title, .modernism-text');

  if (elements.length === 0) return;

  function checkVisibility() {
    elements.forEach(element => {
      const position = element.getBoundingClientRect();

      if (position.top < window.innerHeight - 100 && !element.classList.contains('animated')) {
        element.classList.add('animated');
      }
    });
  }

  checkVisibility();
  window.addEventListener('scroll', checkVisibility);
}
function initTimelineAnimation() {
  const timelineItems = document.querySelectorAll('.timeline-item');

  if (timelineItems.length === 0) return;
  function checkTimelineVisibility() {
    timelineItems.forEach(item => {
      const position = item.getBoundingClientRect();
      if (position.top < window.innerHeight - 150 && !item.classList.contains('animated')) {
        item.classList.add('animated');
      }
    });
  }
  checkTimelineVisibility();
  window.addEventListener('scroll', checkTimelineVisibility);
}
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', function () {
    initModernismAnimation();
    initTimelineAnimation();
  });
} else {
  initModernismAnimation();
  initTimelineAnimation();
}

const heroVideo = document.getElementById('heroVideo');
if (heroVideo) {
  const mobileMediaQuery = window.matchMedia('(max-width: 767px)');

  function getVideoSource(isMobile) {
    return isMobile ? heroVideo.dataset.srcMobile : heroVideo.dataset.srcDesktop;
  }

  function updateHeroVideo(event) {
    const isMobile = event.matches ?? mobileMediaQuery.matches;
    const newSource = getVideoSource(isMobile);

    if (heroVideo.currentSrc && heroVideo.currentSrc.includes(newSource)) return;

    const wasPlaying = !heroVideo.paused && !heroVideo.ended;

    heroVideo.src = newSource;
    heroVideo.load();

    if (wasPlaying || heroVideo.autoplay) {
      heroVideo.play().catch(() => { });
    }
  }

  updateHeroVideo(mobileMediaQuery);

  if (mobileMediaQuery.addEventListener) {
    mobileMediaQuery.addEventListener('change', updateHeroVideo);
  } else {
    mobileMediaQuery.addListener(updateHeroVideo);
  }
}

document.addEventListener('DOMContentLoaded', function () {
  const quantityControls = document.querySelectorAll('.quantity-controls');

  quantityControls.forEach(control => {
    const minusBtn = control.querySelector('.bi-dash').parentElement;
    const plusBtn = control.querySelector('.bi-plus').parentElement;
    const quantitySpan = control.querySelector('span');
    const quantityValue = control.querySelector('.quantity-value');

    if (quantitySpan && !quantityValue) {
      minusBtn.addEventListener('click', function (e) {
        e.preventDefault();
        let currentQuantity = parseInt(quantitySpan.textContent);
        if (currentQuantity > 1) {
          quantitySpan.textContent = currentQuantity - 1;
        }
      });

      plusBtn.addEventListener('click', function (e) {
        e.preventDefault();
        let currentQuantity = parseInt(quantitySpan.textContent);
        quantitySpan.textContent = currentQuantity + 1;
      });
    }

    if (quantityValue) {
      minusBtn.addEventListener('click', function (e) {
        e.preventDefault();
        let currentQuantity = parseInt(quantityValue.textContent);
        if (currentQuantity > 1) {
          quantityValue.textContent = currentQuantity - 1;
        }
      });

      plusBtn.addEventListener('click', function (e) {
        e.preventDefault();
        let currentQuantity = parseInt(quantityValue.textContent);
        quantityValue.textContent = currentQuantity + 1;
      });
    }
  });

  const quantityButtons = document.querySelectorAll('.quantity-btn');

  quantityButtons.forEach(button => {
    button.addEventListener('click', function (e) {
      e.preventDefault();
      const action = this.dataset.action;
      const control = this.closest('.quantity-controls');
      const quantityDisplay = control.querySelector('.quantity-value') || control.querySelector('span');

      if (quantityDisplay) {
        let currentQuantity = parseInt(quantityDisplay.textContent);

        if (action === 'decrease' && currentQuantity > 1) {
          quantityDisplay.textContent = currentQuantity - 1;
        } else if (action === 'increase') {
          quantityDisplay.textContent = currentQuantity + 1;
        }
      }
    });
  });
});

const AUTH_KEY = 'is_auth';
const ADMIN_AUTH_KEY = 'is_admin_auth';

function isLoggedIn() { return sessionStorage.getItem(AUTH_KEY) === '1'; }
function setLoggedIn() { sessionStorage.setItem(AUTH_KEY, '1'); }
function clearLoggedIn() { sessionStorage.removeItem(AUTH_KEY); }

function isAdminLoggedIn() { return sessionStorage.getItem(ADMIN_AUTH_KEY) === '1'; }
function setAdminLoggedIn() { sessionStorage.setItem(ADMIN_AUTH_KEY, '1'); }
function clearAdminLoggedIn() { sessionStorage.removeItem(ADMIN_AUTH_KEY); }

function updateNavbar() {
  const guestMenu = document.querySelector('#navGuest');
  const userMenu = document.querySelector('#navUser');
  const profileName = document.querySelector('#navProfileName');
  const loginLink = document.querySelector('#navGuest a');

  if (!guestMenu || !userMenu) return;

  if (isLoggedIn()) {
    if (profileName) profileName.textContent = 'Mi perfil';
    guestMenu.classList.add('d-none');
    userMenu.classList.remove('d-none');
  } else {
    userMenu.classList.add('d-none');
    guestMenu.classList.remove('d-none');
    if (loginLink) loginLink.href = '/login';
  }
}

function handleRouteGuards() {
  if (document.body.dataset.needAdminGuest === 'true' && isAdminLoggedIn()) {
    location.replace('/admin/dashboard');
  }
  if (document.body.dataset.needAdminAuth === 'true' && !isAdminLoggedIn()) {
    if (window.location.pathname.includes('/admin/')) {
      location.replace('/admin/login');
    } else {
      location.replace('/admin/login');
    }
  }
}

function setupAuthEvents() {
  const adminLoginForm = document.querySelector('#adminLoginForm');
  if (adminLoginForm) {
    adminLoginForm.addEventListener('submit', (e) => {
      e.preventDefault();
      if (adminLoginForm.checkValidity()) {
        setAdminLoggedIn();
        location.href = '/admin/dashboard';
      } else {
        adminLoginForm.reportValidity();
      }
    });
  }
}

function validatePasswordStrength(input) {
  const isValid = input.value.length >= 8;
  input.classList.toggle('is-invalid', !isValid);
  input.classList.toggle('is-valid', isValid && input.value.length > 0);
  return isValid;
}

function validateEditUserPasswordStrength(input) {
  if (input.value.length === 0) {
    input.classList.remove('is-invalid', 'is-valid');
    return true;
  }
  
  const isValid = input.value.length >= 8;
  input.classList.toggle('is-invalid', !isValid);
  input.classList.toggle('is-valid', isValid);
  return isValid;
}

function validatePasswordMatch() {
  const password = document.getElementById('newPassword');
  const confirmPassword = document.getElementById('confirmPassword');
  
  if (!password || !confirmPassword) return true;
  
  const isMatching = password.value === confirmPassword.value;
  const hasValue = confirmPassword.value.length > 0;
  
  confirmPassword.classList.toggle('is-invalid', !isMatching && hasValue);
  confirmPassword.classList.toggle('is-valid', isMatching && hasValue);
  
  return isMatching;
}

function validateAdminPasswordMatch() {
  const password = document.getElementById('adminPassword');
  const confirmPassword = document.getElementById('adminPasswordConfirm');
  
  if (!password || !confirmPassword) return true;
  
  const isMatching = password.value === confirmPassword.value;
  const hasValue = confirmPassword.value.length > 0;
  
  confirmPassword.classList.toggle('is-invalid', !isMatching && hasValue);
  confirmPassword.classList.toggle('is-valid', isMatching && hasValue);
  
  return isMatching;
}

function validateUserPasswordMatch() {
  const password = document.getElementById('newUserPassword');
  const confirmPassword = document.getElementById('confirmUserPassword');
  
  if (!password || !confirmPassword) return;
  
  const isMatching = password.value === confirmPassword.value;
  confirmPassword.classList.toggle('is-invalid', !isMatching && confirmPassword.value.length > 0);
  confirmPassword.classList.toggle('is-valid', isMatching && confirmPassword.value.length > 0);
  
  return isMatching;
}

function validateEditUserPasswordMatch() {
  const password = document.getElementById('editUserPassword');
  const confirmPassword = document.getElementById('confirmEditUserPassword');
  
  if (!password || !confirmPassword) return;

  if (!password.value && !confirmPassword.value) {
    confirmPassword.classList.remove('is-invalid', 'is-valid');
    return true;
  }
  
  const isMatching = password.value === confirmPassword.value;
  confirmPassword.classList.toggle('is-invalid', !isMatching && confirmPassword.value.length > 0);
  confirmPassword.classList.toggle('is-valid', isMatching && confirmPassword.value.length > 0);
  
  return isMatching;
}

function setupPasswordValidation() {
  const newPasswordInput = document.getElementById('newPassword');
  const confirmPasswordInput = document.getElementById('confirmPassword');
  
  if (newPasswordInput && confirmPasswordInput) {
    newPasswordInput.addEventListener('input', (e) => validatePasswordStrength(e.target));
    confirmPasswordInput.addEventListener('input', validatePasswordMatch);
  }

  const adminPasswordInput = document.getElementById('adminPassword');
  const adminConfirmPasswordInput = document.getElementById('adminPasswordConfirm');
  
  if (adminPasswordInput && adminConfirmPasswordInput) {
    adminPasswordInput.addEventListener('input', (e) => validatePasswordStrength(e.target));
    adminConfirmPasswordInput.addEventListener('input', validateAdminPasswordMatch);
  }

  const newUserPasswordInput = document.getElementById('newUserPassword');
  const confirmUserPasswordInput = document.getElementById('confirmUserPassword');
  
  if (newUserPasswordInput && confirmUserPasswordInput) {
    newUserPasswordInput.addEventListener('input', (e) => validatePasswordStrength(e.target));
    confirmUserPasswordInput.addEventListener('input', validateUserPasswordMatch);
  }

  const editUserPasswordInput = document.getElementById('editUserPassword');
  const confirmEditUserPasswordInput = document.getElementById('confirmEditUserPassword');
  
  if (editUserPasswordInput && confirmEditUserPasswordInput) {
    editUserPasswordInput.addEventListener('input', (e) => validateEditUserPasswordStrength(e.target));
    confirmEditUserPasswordInput.addEventListener('input', validateEditUserPasswordMatch);
  }
}

function setupProfileEvents() {

  const saveAdminBtn = document.getElementById('btnSaveAdminProfile');
  const adminMsgBox = document.getElementById('adminProfileMessage');

  if (saveAdminBtn && adminMsgBox) {
    const showAdminMessage = (message, isError = false) => {
      const alertClass = isError ? 'alert-danger' : 'alert-success';
      adminMsgBox.innerHTML = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
          ${message}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      `;
      adminMsgBox.scrollIntoView({ behavior: 'smooth', block: 'start' });
    };
  }


  const productNewForm = document.getElementById('productNewForm');
  const productNewMsgBox = document.getElementById('productNewMessage');

  if (productNewForm && productNewMsgBox) {
    productNewForm.addEventListener('submit', (e) => {
      e.preventDefault();
      productNewMsgBox.innerHTML = `
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <strong>Producto creado con éxito.</strong>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      `;
      productNewMsgBox.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  }


}

document.addEventListener('DOMContentLoaded', () => {
  if (window.location.pathname.includes('/admin/') && 
      !window.location.pathname.includes('login.html') && 
      !isAdminLoggedIn()) {
    setAdminLoggedIn();
  }
  
  handleRouteGuards();
  updateNavbar();
  setupAuthEvents();
  setupPasswordValidation();
  setupProfileEvents();
});
function changeQuantity(productId, change) {
  const span = document.getElementById('qty_' + productId);
  if (!span) return; // Si no existe el elemento, sale

  const currentValue = parseInt(span.textContent);
  let maxValue = 999; 

  // límites máximos por producto según stock disponible
  if (productId === 'prod1') maxValue = 15;
  else if (productId === 'prod3') maxValue = 6;
  else if (productId === 'prod4') maxValue = 3;

  const newValue = Math.max(0, Math.min(maxValue, currentValue + change));
  span.textContent = newValue;
}

// Función para agregar productos a la orden en proceso
// Valida que haya cantidad seleccionada antes de agregar
function addToOrder(productId) {
  const qtySpan = document.getElementById('qty_' + productId);
  if (!qtySpan) return; // Si no existe el elemento, salir

  const quantity = parseInt(qtySpan.textContent);

  if (quantity > 0) {
    alert(`Agregado ${quantity} producto(s) a la orden`);
  } else {
    alert('Seleccione una cantidad mayor a 0');
  }
}

// Función para actualizar el costo de envío según el tipo seleccionado
function updateShippingCost(shippingType) {
  const shippingElement = document.getElementById('shipping');
  if (!shippingElement) return; // Si no existe el elemento, salir

  const costs = {
    'standard': '€8,00',
    'express': '€15,00',
    'pickup': '€0,00'
  };

  shippingElement.textContent = costs[shippingType] || '€8,00';
}

// Función para agregar campos de imagen adicionales
function addImageField() {
  const container = document.querySelector('.additional-images-container');
  if (!container) return;

  const newField = document.createElement('div');
  newField.className = 'd-flex gap-2 mb-2';
  newField.innerHTML = `
    <input type="url" class="form-control" placeholder="URL imagen adicional">
    <button type="button" class="btn btn-light-custom" data-action="remove"><i class="bi bi-trash3"></i></button>
  `;

  const addButton = container.querySelector('#addImageBtn');
  if (addButton) {
    addButton.parentElement.insertBefore(newField, addButton.parentElement);
  }
  const removeBtn = newField.querySelector('[data-action="remove"]');
  if (removeBtn) {
    removeBtn.addEventListener('click', function () {
      this.parentElement.remove();
    });
  }
}

// Event listeners para páginas admin
document.addEventListener('DOMContentLoaded', function () {
  // Event listeners para order-new.html
  const quantityButtons = document.querySelectorAll('[data-change]');
  quantityButtons.forEach(button => {
    button.addEventListener('click', function () {
      const productId = this.dataset.product;
      const change = parseInt(this.dataset.change);
      changeQuantity(productId, change);
    });
  });

  const addButtons = document.querySelectorAll('[data-action="add"]');
  addButtons.forEach(button => {
    button.addEventListener('click', function () {
      const productId = this.dataset.product;
      addToOrder(productId);
    });
  });

  const shippingSelect = document.getElementById('shippingSelect');
  if (shippingSelect) {
    shippingSelect.addEventListener('change', function () {
      updateShippingCost(this.value);
    });
  }

  // Event listener para product-new.html
  const addImageBtn = document.getElementById('addImageBtn');
  if (addImageBtn) {
    addImageBtn.addEventListener('click', addImageField);
  }

  // Event listener para profile.html - removed to allow form submission

  // Event listeners para editar imágenes
  const editImageButtons = document.querySelectorAll('[data-action="edit-image"]');
  const hiddenFileInput = document.getElementById('hiddenFileInput');
  const categoryImageInput = document.getElementById('categoryImageInput');

  editImageButtons.forEach(button => {
    button.addEventListener('click', function () {
      if (hiddenFileInput) {
        hiddenFileInput.click();
      } else if (categoryImageInput) {
        categoryImageInput.click();
      }
    });
  });

  const deleteProductImageButtons = document.querySelectorAll('.btn-delete-image');
  const confirmDeleteImageBtn = document.getElementById('confirmModalDeleteImage');
  const imageNameToDelete = document.getElementById('imageNameToDelete');
  let imageIdToDelete = null;

  deleteProductImageButtons.forEach(button => {
    button.addEventListener('click', function () {
      imageIdToDelete = this.dataset.imageId;
      const imageName = this.dataset.imageName;

      if (imageNameToDelete) {
        imageNameToDelete.textContent = imageName;
      }
    });
  });

  if (confirmDeleteImageBtn) {
    confirmDeleteImageBtn.addEventListener('click', function () {
      if (imageIdToDelete) {
        const modal = bootstrap.Modal.getInstance(document.getElementById('modalDeleteImage'));
        if (modal) {
          modal.hide();
        }

        const url = window.location.pathname;
        const productId = url.split('/')[3];

        fetch(`/admin/products/${productId}/images/${imageIdToDelete}`, {
          method: 'DELETE',
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
          }
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            window.location.reload();
          }
        })
        .catch(error => {
          console.error('Error:', error);
          alert('Hubo un error al eliminar la imagen');
        });
      }
    });
  }

  const deleteCategoryImageButton = document.querySelector('.btn-delete-category-image');
  const confirmDeleteCategoryImageBtn = document.getElementById('confirmModalDeleteCategoryImage');
  let categoryIdForImageDelete = null;

  if (deleteCategoryImageButton) {
    deleteCategoryImageButton.addEventListener('click', function () {
      categoryIdForImageDelete = this.dataset.categoryId;
    });
  }

  if (confirmDeleteCategoryImageBtn) {
    confirmDeleteCategoryImageBtn.addEventListener('click', function () {
      if (categoryIdForImageDelete) {
        const modal = bootstrap.Modal.getInstance(document.getElementById('modalDeleteCategoryImage'));
        if (modal) {
          modal.hide();
        }

        fetch(`/admin/categories/${categoryIdForImageDelete}/image`, {
          method: 'DELETE',
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
          }
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            window.location.reload();
          }
        })
        .catch(error => {
          console.error('Error:', error);
          alert('Hubo un error al eliminar la imagen');
        });
      }
    });
  }

  const deleteOrderItemButtons = document.querySelectorAll('.btn-delete-order-item');
  const confirmDeleteOrderItemBtn = document.getElementById('confirmModalDeleteOrderItem');
  const productNameToDelete = document.getElementById('productNameToDelete');
  let itemIdToDelete = null;

  deleteOrderItemButtons.forEach(button => {
    button.addEventListener('click', function () {
      itemIdToDelete = this.dataset.itemId;
      const productName = this.dataset.productName;

      if (productNameToDelete) {
        productNameToDelete.textContent = productName;
      }
    });
  });

  if (confirmDeleteOrderItemBtn) {
    confirmDeleteOrderItemBtn.addEventListener('click', function () {
      if (itemIdToDelete) {
        const modal = bootstrap.Modal.getInstance(document.getElementById('modalDeleteOrderItem'));
        if (modal) {
          modal.hide();
        }

        const url = window.location.pathname;
        const orderId = url.split('/')[3];

        fetch(`/admin/orders/${orderId}/items/${itemIdToDelete}`, {
          method: 'DELETE',
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
          }
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            window.location.reload();
          }
        })
        .catch(error => {
          console.error('Error:', error);
          alert('Hubo un error al eliminar el producto');
        });
      }
    });
  }

  const fileInputs = document.querySelectorAll('input[type="file"]');
  fileInputs.forEach(input => {
    const label = input.previousElementSibling;
    if (label && label.tagName === 'LABEL') {
      const wrapper = document.createElement('div');
      wrapper.className = 'custom-file-wrapper';
      input.parentNode.insertBefore(wrapper, input);
      wrapper.appendChild(input);

      input.addEventListener('change', function() {
        const fileName = this.files[0] ? this.files[0].name : 'Ningún archivo elegido';
        let fileNameDisplay = this.nextElementSibling;
        if (!fileNameDisplay || !fileNameDisplay.classList.contains('file-name-display')) {
          fileNameDisplay = document.createElement('span');
          fileNameDisplay.className = 'file-name-display text-muted ms-2';
          this.parentNode.appendChild(fileNameDisplay);
        }
        fileNameDisplay.textContent = fileName;
      });
    }
  });

  // Event listener para category-new.html - botón de subir imagen
  const uploadImageBtn = document.getElementById('uploadImageBtn');

  if (uploadImageBtn && categoryImageInput) {
    uploadImageBtn.addEventListener('click', function () {
      categoryImageInput.click();
    });
  }

  // Preview de imagen para category-new.html y category-edit.html
  if (categoryImageInput) {
    categoryImageInput.addEventListener('change', function (e) {
      const file = e.target.files[0];
      const categoryImagePreview = document.getElementById('categoryImagePreview');
      const imagePlaceholder = document.getElementById('imagePlaceholder');
      const newImagePreview = document.getElementById('newImagePreview');

      if (file && categoryImagePreview) {
        const reader = new FileReader();
        reader.onload = function (e) {
          categoryImagePreview.src = e.target.result;

          // Para category-new.html
          if (imagePlaceholder) {
            categoryImagePreview.classList.remove('image-preview-hidden');
            imagePlaceholder.classList.add('image-preview-hidden');
          }

          // Para category-edit.html
          if (newImagePreview) {
            newImagePreview.classList.remove('new-image-preview-hidden');
            if (imagePlaceholder) {
              imagePlaceholder.classList.add('image-preview-hidden');
            }
          }
        }
        reader.readAsDataURL(file);
      }
    });
  }

  // Event listener para eliminar producto en products.html
  const deleteProductButtons = document.querySelectorAll('.btn-delete-product');
  const confirmDeleteProductBtn = document.getElementById('confirmModalDeleteProduct');
  const deleteProductForm = document.getElementById('deleteProductForm');
  let productIdToDelete = null;

  if (deleteProductButtons.length > 0 && confirmDeleteProductBtn && deleteProductForm) {
    deleteProductButtons.forEach(button => {
      button.addEventListener('click', function () {
        productIdToDelete = this.getAttribute('data-product-id');
      });
    });

    confirmDeleteProductBtn.addEventListener('click', function () {
      if (productIdToDelete) {
        deleteProductForm.action = `/admin/products/${productIdToDelete}`;
        deleteProductForm.submit();
      }
    });
  }

  // Event listener para eliminar categoría en categories.html
  const deleteCategoryButtons = document.querySelectorAll('.btn-delete-category');
  const confirmDeleteCategoryBtn = document.getElementById('confirmModalDeleteCategory');
  const deleteCategoryForm = document.getElementById('deleteCategoryForm');
  let categoryIdToDelete = null;

  if (deleteCategoryButtons.length > 0 && confirmDeleteCategoryBtn && deleteCategoryForm) {
    deleteCategoryButtons.forEach(button => {
      button.addEventListener('click', function () {
        categoryIdToDelete = this.getAttribute('data-category-id');
      });
    });

    confirmDeleteCategoryBtn.addEventListener('click', function () {
      if (categoryIdToDelete) {
        deleteCategoryForm.action = `/admin/categories/${categoryIdToDelete}`;
        deleteCategoryForm.submit();
      }
    });
  }

  // Event listener para eliminar usuario en users.html
  const deleteUserButtons = document.querySelectorAll('.btn-delete-user');
  const confirmDeleteUserBtn = document.getElementById('confirmModalDeleteUser');
  const deleteUserForm = document.getElementById('deleteUserForm');
  let userIdToDelete = null;

  if (deleteUserButtons.length > 0 && confirmDeleteUserBtn && deleteUserForm) {
    deleteUserButtons.forEach(button => {
      button.addEventListener('click', function () {
        userIdToDelete = this.getAttribute('data-user-id');
      });
    });

    confirmDeleteUserBtn.addEventListener('click', function () {
      if (userIdToDelete) {
        deleteUserForm.action = `/admin/users/${userIdToDelete}`;
        deleteUserForm.submit();
      }
    });
  }

  // Event listener para eliminar orden en orders.html
  const deleteOrderButtons = document.querySelectorAll('.btn-delete-order');
  const confirmDeleteOrderBtn = document.getElementById('confirmModalDeleteOrder');
  const deleteOrderForm = document.getElementById('deleteOrderForm');
  let orderIdToDelete = null;

  if (deleteOrderButtons.length > 0 && confirmDeleteOrderBtn && deleteOrderForm) {
    deleteOrderButtons.forEach(button => {
      button.addEventListener('click', function () {
        orderIdToDelete = this.getAttribute('data-order-id');
      });
    });

    confirmDeleteOrderBtn.addEventListener('click', function () {
      if (orderIdToDelete) {
        deleteOrderForm.action = `/admin/orders/${orderIdToDelete}`;
        deleteOrderForm.submit();
      }
    });
  }
});

// Mostrar/ocultar dropdown de productos
function toggleProductDropdown() {
  const dropdown = document.getElementById('productDropdown');
  dropdown.classList.toggle('show');
}

// Array para almacenar productos en order-new
let orderProducts = [];

// Seleccionar producto del dropdown
function selectProduct(productId, sku, name, description, price, stock) {
  if (stock <= 0) return;

  document.getElementById('productSearch').value = '';
  document.getElementById('productDropdown').classList.remove('show');

  const url = window.location.pathname;

  // Detectar si estamos en order-new o order-edit
  if (url.includes('/orders/new')) {
    // order-new: agregar producto en memoria
    addProductToNewOrder(productId, sku, name, price);
  } else {
    // order-edit: agregar producto a orden existente vía API
    const orderId = url.split('/')[3];

    fetch(`/admin/orders/${orderId}/items`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Accept': 'application/json',
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        product_id: productId,
        quantity: 1
      })
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        window.location.reload();
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('Hubo un error al agregar el producto');
    });
  }
}

// Agregar producto a nueva orden (en memoria)
function addProductToNewOrder(productId, sku, name, price) {
  // Verificar si el producto ya existe
  const existingProduct = orderProducts.find(p => p.productId === productId);

  if (existingProduct) {
    existingProduct.quantity++;
  } else {
    orderProducts.push({
      productId: productId,
      sku: sku,
      name: name,
      price: parseFloat(price),
      quantity: 1
    });
  }

  renderOrderProducts();
  calculateTotals();
}

// Renderizar lista de productos en order-new
function renderOrderProducts() {
  const container = document.getElementById('productsListContainer');

  if (!container) return;

  if (orderProducts.length === 0) {
    container.innerHTML = `
      <div class="text-center text-muted py-4">
        No hay productos agregados. Usa el buscador de arriba para agregar productos.
      </div>
    `;
    return;
  }

  let html = `
    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th>Producto</th>
            <th class="text-center">Cantidad</th>
            <th class="text-end">Precio Unit.</th>
            <th class="text-end">Subtotal</th>
            <th class="text-center">Acciones</th>
          </tr>
        </thead>
        <tbody>
  `;

  orderProducts.forEach((product, index) => {
    const subtotal = product.price * product.quantity;
    html += `
      <tr>
        <td>
          <div>
            <div class="fw-semibold">${product.name}</div>
            <small class="text-muted">SKU: ${product.sku}</small>
          </div>
        </td>
        <td class="text-center">
          <div class="quantity-controls d-flex align-items-center justify-content-center">
            <button type="button" class="custom-btn btn-outline-custom btn-small" onclick="changeProductQuantity(${index}, -1)">
              <i class="bi bi-dash"></i>
            </button>
            <span class="mx-2">${product.quantity}</span>
            <button type="button" class="custom-btn btn-outline-custom btn-small" onclick="changeProductQuantity(${index}, 1)">
              <i class="bi bi-plus"></i>
            </button>
          </div>
        </td>
        <td class="text-end">€${product.price.toFixed(2).replace('.', ',')}</td>
        <td class="text-end">€${subtotal.toFixed(2).replace('.', ',')}</td>
        <td class="text-center">
          <button type="button" class="custom-btn btn-danger-custom btn-sm" onclick="removeProduct(${index})">
            <i class="bi bi-trash3"></i>
          </button>
        </td>
      </tr>
    `;
  });

  html += `
        </tbody>
      </table>
    </div>
  `;

  container.innerHTML = html;
}

// Cambiar cantidad de producto
function changeProductQuantity(index, change) {
  if (orderProducts[index]) {
    orderProducts[index].quantity += change;

    if (orderProducts[index].quantity < 1) {
      orderProducts[index].quantity = 1;
    }

    renderOrderProducts();
    calculateTotals();
  }
}

// Eliminar producto
function removeProduct(index) {
  orderProducts.splice(index, 1);
  renderOrderProducts();
  calculateTotals();
}

// Calcular totales
function calculateTotals() {
  const subtotal = orderProducts.reduce((sum, product) => {
    return sum + (product.price * product.quantity);
  }, 0);

  const taxInput = document.getElementById('taxInput');
  const tax = taxInput ? parseFloat(taxInput.value) || 0 : 0;
  const shipping = 0; // Envío gratuito por defecto
  const total = subtotal + tax + shipping;

  // Actualizar UI
  const subtotalEl = document.getElementById('subtotalProductos');
  const totalEl = document.getElementById('total');

  if (subtotalEl) {
    subtotalEl.textContent = `€${subtotal.toFixed(2).replace('.', ',')}`;
  }

  if (totalEl) {
    totalEl.textContent = `€${total.toFixed(2).replace('.', ',')}`;
  }

  // Actualizar campos hidden
  const subtotalHidden = document.getElementById('subtotalHidden');
  const totalHidden = document.getElementById('totalHidden');

  if (subtotalHidden) subtotalHidden.value = subtotal.toFixed(2);
  if (totalHidden) totalHidden.value = total.toFixed(2);
}

// Filtrar productos por búsqueda
function filterProducts() {
  const searchInput = document.getElementById('productSearch');
  const searchValue = searchInput.value.toLowerCase();
  const productOptions = document.querySelectorAll('.product-option');
  
  productOptions.forEach(option => {
    const text = option.textContent.toLowerCase();
    if (text.includes(searchValue)) {
      option.style.display = 'block';
    } else {
      option.style.display = 'none';
    }
  });
  
  const dropdown = document.getElementById('productDropdown');
  if (searchValue.length > 0) {
    dropdown.classList.add('show');
  } else {
    dropdown.classList.remove('show');
  }
}

// Mostrar/ocultar dropdown de clientes
function toggleClientDropdown() {
  const dropdown = document.getElementById('clientDropdown');
  dropdown.classList.toggle('show');
}

// Seleccionar cliente del dropdown
function selectClient(id, fullName, email, nombre, apellido, telefono) {
  document.getElementById('clientSearch').value = fullName + ' - ' + email;
  document.getElementById('clientId').value = id;
  document.getElementById('clientEmail').value = email;
  document.getElementById('clientNombre').value = nombre;
  document.getElementById('clientApellido').value = apellido;
  document.getElementById('clientTelefono').value = telefono;
  
  document.getElementById('clientDropdown').classList.remove('show');
}

// Filtrar clientes por búsqueda
function filterClients() {
  const searchInput = document.getElementById('clientSearch');
  const searchValue = searchInput.value.toLowerCase();
  const clientOptions = document.querySelectorAll('.client-option');
  
  clientOptions.forEach(option => {
    const text = option.textContent.toLowerCase();
    if (text.includes(searchValue)) {
      option.style.display = 'block';
    } else {
      option.style.display = 'none';
    }
  });
  
  const dropdown = document.getElementById('clientDropdown');
  if (searchValue.length > 0) {
    dropdown.classList.add('show');
  }
  
  if (searchValue === '') {
    document.getElementById('clientId').value = '';
    document.getElementById('clientEmail').value = '';
    document.getElementById('clientNombre').value = '';
    document.getElementById('clientApellido').value = '';
    document.getElementById('clientTelefono').value = '';
    dropdown.classList.remove('show');
  }
}

// Incrementar cantidad de producto
function increaseQuantity(button) {
  const quantitySpan = button.parentElement.querySelector('.quantity-value');
  let currentQuantity = parseInt(quantitySpan.textContent);
  const newQuantity = currentQuantity + 1;
  const itemId = button.dataset.itemId;

  if (itemId) {
    updateQuantityOnServer(itemId, newQuantity);
  } else {
    quantitySpan.textContent = newQuantity;
    updateSubtotal(button);
  }
}

// Disminuir cantidad de producto
function decreaseQuantity(button) {
  const quantitySpan = button.parentElement.querySelector('.quantity-value');
  let currentQuantity = parseInt(quantitySpan.textContent);
  if (currentQuantity > 1) {
    const newQuantity = currentQuantity - 1;
    const itemId = button.dataset.itemId;

    if (itemId) {
      updateQuantityOnServer(itemId, newQuantity);
    } else {
      quantitySpan.textContent = newQuantity;
      updateSubtotal(button);
    }
  }
}

// Actualizar cantidad en el servidor
function updateQuantityOnServer(itemId, quantity) {
  const url = window.location.pathname;
  const orderId = url.split('/')[3];

  fetch(`/admin/orders/${orderId}/items/${itemId}`, {
    method: 'PATCH',
    headers: {
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
      'Accept': 'application/json',
      'Content-Type': 'application/json',
    },
    body: JSON.stringify({ quantity: quantity })
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      window.location.reload();
    }
  })
  .catch(error => {
    console.error('Error:', error);
    alert('Hubo un error al actualizar la cantidad');
  });
}

// Actualizar subtotal de producto
function updateSubtotal(button) {
  const row = button.closest('tr');
  const quantitySpan = row.querySelector('.quantity-value');
  const quantity = parseInt(quantitySpan.textContent);
  
  const priceCell = row.querySelector('.text-end.d-none.d-lg-table-cell') || row.querySelector('.text-end');
  if (priceCell) {
    const unitPrice = parseFloat(priceCell.textContent.replace('€', '').replace(',', '.'));
    const subtotalCell = row.querySelector('td:nth-last-child(2)');
    const newSubtotal = (unitPrice * quantity).toFixed(2);
    subtotalCell.textContent = '€' + newSubtotal.replace('.', ',');
  }
  
  updateTotals();
}

// Actualizar totales generales
function updateTotals() {
  let subtotalProducts = 0;
  
  const subtotalCells = document.querySelectorAll('tbody tr td:nth-last-child(2)');
  subtotalCells.forEach(cell => {
    const value = parseFloat(cell.textContent.replace('€', '').replace(',', '.'));
    if (!isNaN(value)) {
      subtotalProducts += value;
    }
  });

  const shipping = 0;
  const total = subtotalProducts + shipping;
  
  const subtotalElement = document.getElementById('subtotalProductos');
  const totalElement = document.getElementById('total');
  
  if (subtotalElement) {
    subtotalElement.textContent = '€' + subtotalProducts.toFixed(2).replace('.', ',');
  }
  
  if (totalElement) {
    totalElement.textContent = '€' + total.toFixed(2).replace('.', ',');
  }
}

// Guardar orden
function saveOrder() {
  const orderNewMsgBox = document.getElementById('orderNewMessage');
  const orderEditMsgBox = document.getElementById('orderEditMessage');
  
  if (orderNewMsgBox) {
    orderNewMsgBox.innerHTML = `
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Orden creada con éxito.</strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    `;
    orderNewMsgBox.scrollIntoView({ behavior: 'smooth', block: 'start' });
  } else if (orderEditMsgBox) {
    orderEditMsgBox.innerHTML = `
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Orden actualizada con éxito.</strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    `;
    orderEditMsgBox.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }
}

// Event listeners adicionales para órdenes
document.addEventListener('DOMContentLoaded', function() {
  // Event listeners para búsqueda de productos
  const productSearchInput = document.getElementById('productSearch');
  if (productSearchInput) {
    productSearchInput.addEventListener('click', toggleProductDropdown);
    productSearchInput.addEventListener('keyup', filterProducts);
  }

  // Event listeners para búsqueda de clientes
  const clientSearchInput = document.getElementById('clientSearch');
  if (clientSearchInput) {
    clientSearchInput.addEventListener('click', toggleClientDropdown);
    clientSearchInput.addEventListener('keyup', filterClients);
  }

  // Event listeners para selección de productos
  const productOptions = document.querySelectorAll('.product-option');
  productOptions.forEach(option => {
    option.addEventListener('click', function(e) {
      e.preventDefault();
      const productId = this.dataset.productId;
      const sku = this.dataset.sku;
      const name = this.dataset.name;
      const description = this.dataset.description;
      const price = parseFloat(this.dataset.price);
      const stock = parseInt(this.dataset.stock);
      selectProduct(productId, sku, name, description, price, stock);
    });
  });

  // Event listeners para selección de clientes
  const clientOptions = document.querySelectorAll('.client-option');
  clientOptions.forEach(option => {
    option.addEventListener('click', function(e) {
      e.preventDefault();
      const id = this.dataset.clientId;
      const fullName = this.dataset.fullName;
      const email = this.dataset.email;
      const nombre = this.dataset.nombre;
      const apellido = this.dataset.apellido;
      const telefono = this.dataset.telefono;
      selectClient(id, fullName, email, nombre, apellido, telefono);
    });
  });

  // Event listeners para botones de cantidad
  const quantityButtons = document.querySelectorAll('[data-action="increase"], [data-action="decrease"]');
  quantityButtons.forEach(button => {
    button.addEventListener('click', function(e) {
      e.preventDefault();
      const action = this.dataset.action;
      if (action === 'increase') {
        increaseQuantity(this);
      } else if (action === 'decrease') {
        decreaseQuantity(this);
      }
    });
  });

  // Event listener para botón guardar orden
  const saveOrderBtn = document.getElementById('saveOrderBtn');
  if (saveOrderBtn) {
    saveOrderBtn.addEventListener('click', function(e) {
      e.preventDefault();
      saveOrder();
    });
  }

  // Event listeners para botones con redirección
  const redirectButtons = document.querySelectorAll('[data-redirect]');
  redirectButtons.forEach(button => {
    button.addEventListener('click', function(e) {
      e.preventDefault();
      const url = this.dataset.redirect;
      if (url) {
        window.location.href = url;
      }
    });
  });

  // Event listener para cambio de impuesto en order-new
  const taxInput = document.getElementById('taxInput');
  if (taxInput) {
    taxInput.addEventListener('input', calculateTotals);
  }

  // Event listener para submit del formulario de order-new
  const orderForm = document.getElementById('orderForm');
  if (orderForm && window.location.pathname.includes('/orders/new')) {
    orderForm.addEventListener('submit', function(e) {
      e.preventDefault();

      // Validar que haya al menos un producto
      if (orderProducts.length === 0) {
        alert('Debes agregar al menos un producto a la orden');
        return;
      }

      // Agregar productos como campos hidden al formulario
      orderProducts.forEach((product, index) => {
        const inputProductId = document.createElement('input');
        inputProductId.type = 'hidden';
        inputProductId.name = `products[${index}][product_id]`;
        inputProductId.value = product.productId;
        orderForm.appendChild(inputProductId);

        const inputQuantity = document.createElement('input');
        inputQuantity.type = 'hidden';
        inputQuantity.name = `products[${index}][quantity]`;
        inputQuantity.value = product.quantity;
        orderForm.appendChild(inputQuantity);

        const inputPrice = document.createElement('input');
        inputPrice.type = 'hidden';
        inputPrice.name = `products[${index}][unit_price]`;
        inputPrice.value = product.price;
        orderForm.appendChild(inputPrice);
      });

      // Agregar customer_name desde el select de usuario
      const userSelect = orderForm.querySelector('select[name="user_id"]');
      if (userSelect) {
        const selectedOption = userSelect.options[userSelect.selectedIndex];
        const customerName = selectedOption.text;

        let customerNameInput = orderForm.querySelector('input[name="customer_name"]');
        if (!customerNameInput) {
          customerNameInput = document.createElement('input');
          customerNameInput.type = 'hidden';
          customerNameInput.name = 'customer_name';
          orderForm.appendChild(customerNameInput);
        }
        customerNameInput.value = customerName;
      }

      // Enviar el formulario
      orderForm.submit();
    });
  }

  // Cerrar dropdowns al hacer clic fuera
  document.addEventListener('click', function(event) {
    const productDropdown = document.getElementById('productDropdown');
    const productSearchInput = document.getElementById('productSearch');
    
    if (productDropdown && productSearchInput) {
      if (!productDropdown.contains(event.target) && !productSearchInput.contains(event.target)) {
        productDropdown.classList.remove('show');
      }
    }
    
    const clientDropdown = document.getElementById('clientDropdown');
    const clientSearchInput = document.getElementById('clientSearch');
    
    if (clientDropdown && clientSearchInput) {
      if (!clientDropdown.contains(event.target) && !clientSearchInput.contains(event.target)) {
        clientDropdown.classList.remove('show');
      }
    }
  });
});
