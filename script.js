let admin = document.getElementById('admin');
let form = document.getElementById('form');

if (document.getElementById('admin')) {
  function initMobileMenu() {
    const menuIcon = document.querySelector('.menu-icon');
    const closeIcon = document.querySelector('.close-icon');
    const mobMenu = document.querySelector('.links');

    if (menuIcon && mobMenu) {
      const toggle = () => {
        mobMenu.classList.toggle('active');
        menuIcon.classList.toggle('active');
      };
      menuIcon.addEventListener('click', toggle);
      closeIcon?.addEventListener('click', toggle);
    }
  }

  function initExitButton() {
    document.querySelectorAll('.btn.exit').forEach(btn => {
      btn.addEventListener('click', () => {
        window.location.href = 'adminApp.php?action=logout&t';
      });
    });
  }

  function initHeaderSaveButton() {
    document.querySelectorAll('.btn.save.update').forEach(btn => {
      btn.addEventListener('click', () => {
        alert('Сохранено!');
      });
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    initMobileMenu();
    initExitButton();
    initHeaderSaveButton();

    if (document.getElementById('serviceForm')) {
      const form = document.getElementById('serviceForm');
      const serviceId = document.getElementById('serviceId');
      const deleteBtn = document.getElementById('deleteBtn');
      const imageUpload = document.getElementById('image-upload');
      const imageUrlInput = document.getElementById('serviceImageUrl');

      function resetServiceForm() {
        form.reset();

        let currentFileInput = form.querySelector('input[name="image"]');

        const newFileInput = document.createElement('input');
        newFileInput.type = 'file';
        newFileInput.name = 'image';
        newFileInput.accept = 'image/*';

        if (currentFileInput && currentFileInput.parentNode) {
          currentFileInput.parentNode.replaceChild(newFileInput, currentFileInput);
        } else {
          imageUpload.appendChild(newFileInput);
        }

        imageUpload.querySelector('img.preview')?.remove();

        const span = imageUpload.querySelector('span');
        if (span) span.style.display = 'inline';

        serviceId.value = '';
        imageUrlInput.value = '';
        deleteBtn.style.display = 'none';
      }

      // Предпросмотр 
      imageUpload.addEventListener('change', e => {
        if (e.target.type !== 'file' || e.target.name !== 'image') return;

        const file = e.target.files?.[0];
        if (!file) return;

        imageUpload.querySelector('img.preview')?.remove();

        const reader = new FileReader();
        reader.onload = ev => {
          const img = document.createElement('img');
          img.className = 'preview';
          imageUpload.insertBefore(img, e.target);

          img.src = ev.target.result;

          imageUpload.querySelector('span')?.style.setProperty('display', 'none');
        };
        reader.readAsDataURL(file);
      });

      // Загрузка существующей услуги
      document.querySelectorAll('#serviceList li').forEach(li => {
        li.addEventListener('click', async () => {
          const id = li.dataset.id;
          if (!id) return;

          try {
            const res = await fetch('', {
              method: 'POST',
              headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
              body: `action=get&id=${encodeURIComponent(id)}`
            });
            const data = await res.json();

            if (data?.id) {
              serviceId.value = data.id;
              document.getElementById('serviceName').value = data.service_name || '';
              document.getElementById('serviceTime').value = data.time || '';
              document.getElementById('serviceDesc').value = data.description || '';
              document.getElementById('serviceQuantity').value = data.quantity || '';
              document.getElementById('servicePrice').value = data.price || '';
              imageUrlInput.value = data.image_url || '';

              deleteBtn.style.display = 'inline-block';

              imageUpload.querySelector('img.preview')?.remove();

              if (data.image_url) {
                const img = document.createElement('img');
                img.className = 'preview';
                imageUpload.insertBefore(img, imageUpload.querySelector('input'));

                img.src = data.image_url + '?v=' + Date.now();
                imageUpload.querySelector('span')?.style.setProperty('display', 'none');
              }
            } else {
              alert('Услуга не найдена');
            }
          } catch (err) {
            console.error(err);
            alert('Ошибка загрузки');
          }
        });
      });

      // Сохранение
      form.addEventListener('submit', async e => {
        e.preventDefault();

        const isNew = !serviceId.value.trim();
        const fileInput = form.querySelector('input[name="image"]');
        const hasFile = fileInput?.files?.length > 0;

        if (isNew && !hasFile) {
          alert('Загрузите картинку для новой услуги');
          return;
        }

        const formData = new FormData(form);
        formData.append('action', 'save');

        try {
          const res = await fetch('', { method: 'POST', body: formData });
          const data = await res.json();

          if (data.success) {
            alert('Сохранено');
            if (data.id) serviceId.value = data.id;
            deleteBtn.style.display = 'inline-block';
            location.reload();
          } else {
            alert(data.message || 'Ошибка сохранения');
          }
        } catch (err) {
          console.error(err);
          alert('Ошибка сети');
        }
      });

      // Удаление
      deleteBtn?.addEventListener('click', async () => {
        if (!confirm('Удалить навсегда?')) return;
        const id = serviceId.value.trim();
        if (!id) return;

        try {
          const res = await fetch('', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `action=delete&id=${encodeURIComponent(id)}`
          });
          const data = await res.json();

          if (data.success) {
            alert('Удалено');
            resetServiceForm();
            location.reload();
          } else {
            alert(data.message || 'Ошибка удаления');
          }
        } catch (err) {
          alert('Ошибка удаления');
        }
      });


      document.querySelector('.btn.add')?.addEventListener('click', () => {
        resetServiceForm();
      });
    }


    // Страница ЗАЯВОК
    else if (document.querySelector('.table') || document.querySelector('.app.mob')) {

      document.querySelectorAll('.order-title-wrapper').forEach(header => {
        header.addEventListener('click', () => {
          header.closest('.order-item').classList.toggle('active');
        });
      });

      document.querySelectorAll('[contenteditable="true"], .status-select, .photographer-select, .service-select, .date-input, .time-input').forEach(el => {
        el.dataset.original =
          (el.tagName === 'SELECT' || el.tagName === 'INPUT') ? el.value : el.textContent.trim();

        const markChanged = () => {
          const container = el.closest('tr') || el.closest('.order-item');
          if (container) container.classList.add('changed');
        };

        if (el.tagName === 'SELECT' || el.tagName === 'INPUT') {
          el.addEventListener('change', markChanged);
        } else {
          el.addEventListener('input', markChanged);
        }
      });

      document.querySelectorAll('.btn.save.update').forEach(btn => {
        btn.addEventListener('click', async () => {
          const updates = [];


          document.querySelectorAll('tr[data-id]').forEach(row => {
            const id = row.dataset.id;

            row.querySelectorAll('[contenteditable="true"]').forEach(el => {
              const current = el.textContent.trim();
              if (current !== el.dataset.original) {
                updates.push({
                  id: id,
                  field: el.dataset.field,
                  value: current
                });
              }
            });

            const statusSelect = row.querySelector('.status-select');
            if (statusSelect && statusSelect.value !== statusSelect.dataset.original) {
              updates.push({
                id: id,
                field: 'status_id',
                value: statusSelect.value
              });
            }

            const photoSelect = row.querySelector('.photographer-select');
            if (photoSelect && photoSelect.value !== photoSelect.dataset.original) {
              updates.push({
                id: id,
                field: 'photographer_id',
                value: photoSelect.value
              });
            }

            const serviceSelect = row.querySelector('.service-select');
            if (serviceSelect && serviceSelect.value !== serviceSelect.dataset.original) {
              updates.push({
                id: id,
                field: 'service_id',
                value: serviceSelect.value
              });
            }


            const dateInput = row.querySelector('.date-input');
            if (dateInput && dateInput.value !== dateInput.dataset.original) {
              updates.push({
                id: id,
                field: 'date',
                value: dateInput.value
              });
            }

            const timeInput = row.querySelector('.time-input');
            if (timeInput && timeInput.value !== timeInput.dataset.original) {
              updates.push({
                id: id,
                field: 'time',
                value: timeInput.value
              });
            }
          });

          document.querySelectorAll('.order-item[data-id]').forEach(item => {
            const id = item.dataset.id;

            item.querySelectorAll('[contenteditable="true"]').forEach(el => {
              const current = el.textContent.trim();
              if (current !== el.dataset.original) {
                updates.push({
                  id: id,
                  field: el.dataset.field,
                  value: current
                });
              }
            });

            const statusSelect = item.querySelector('.status-select');
            if (statusSelect && statusSelect.value !== statusSelect.dataset.original) {
              updates.push({
                id: id,
                field: 'status_id',
                value: statusSelect.value
              });
            }

            const photoSelect = item.querySelector('.photographer-select');
            if (photoSelect && photoSelect.value !== photoSelect.dataset.original) {
              updates.push({
                id: id,
                field: 'photographer_id',
                value: photoSelect.value
              });
            }

            const serviceSelect = item.querySelector('.service-select');
            if (serviceSelect && serviceSelect.value !== serviceSelect.dataset.original) {
              updates.push({
                id: id,
                field: 'service_id',
                value: serviceSelect.value
              });
            }

            const dateInput = item.querySelector('.date-input');
            if (dateInput && dateInput.value !== dateInput.dataset.original) {
              updates.push({
                id: id,
                field: 'date',
                value: dateInput.value
              });
            }

            const timeInput = item.querySelector('.time-input');
            if (timeInput && timeInput.value !== timeInput.dataset.original) {
              updates.push({
                id: id,
                field: 'time',
                value: timeInput.value
              });
            }
          });


          if (updates.length === 0) {
            alert('Нет изменений для сохранения');
            return;
          }

          try {
            const fd = new FormData();
            fd.append('action', 'save_changes');
            fd.append('updates', JSON.stringify(updates));

            const res = await fetch('', {
              method: 'POST',
              body: fd
            });

            const data = await res.json();

            if (data.success) {
              document.querySelectorAll('tr.changed, .order-item.changed').forEach(el => {
                el.classList.remove('changed');
              });

              document.querySelectorAll('[contenteditable="true"], .status-select, .photographer-select, .service-select, .date-input, .time-input').forEach(el => {
                el.dataset.original = (el.tagName === 'SELECT' || el.tagName === 'INPUT') ? el.value : el.textContent.trim();
              });

              alert(data.message || 'Изменения сохранены');
            } else {
              alert(data.message || 'Ошибка сохранения');
            }
          } catch (err) {
            console.error(err);
            alert('Ошибка сети или сервера');
          }
        });
      });

    }
  });



  if (document.getElementById('image-upload')) {
    const uploadArea = document.getElementById('image-upload');
    const fileInput = document.getElementById('imageInput');
    const addBtn = document.getElementById('addReplaceBtn');
    const deleteBtn = document.getElementById('deleteBtn');
    const masonry = document.querySelector('.masonry.admin');

    let selectedId = null;
    let selectedElement = null;
    let isReplaceMode = false;

    masonry.addEventListener('click', e => {
      const img = e.target.closest('img');
      if (!img?.dataset?.id) return;

      if (selectedElement === img) {
        resetAll();
        return;
      }

      resetAll();

      img.classList.add('selected');
      selectedElement = img;
      selectedId = img.dataset.id;
      isReplaceMode = true;

      setPreview(img.src);
      deleteBtn.disabled = false;
      deleteBtn.style.display = 'inline-block';
      addBtn.textContent = 'Заменить фото';
    });

    function setPreview(src) {
      const oldImg = uploadArea.querySelector('img.preview');
      if (oldImg) oldImg.remove();

      const img = document.createElement('img');
      img.className = 'preview';
      img.src = src;
      img.alt = 'Предпросмотр';
      uploadArea.appendChild(img);
    }

    function resetAll() {
      selectedElement?.classList.remove('selected');

      const previewImg = uploadArea.querySelector('img.preview');
      if (previewImg) previewImg.remove();

      fileInput.value = '';
      selectedId = null;
      selectedElement = null;
      isReplaceMode = false;

      deleteBtn.disabled = true;
      deleteBtn.style.display = 'none';
      addBtn.textContent = 'Добавить фото';
    }

    fileInput.addEventListener('change', e => {
      const file = e.target.files?.[0];
      if (!file) return;

      const reader = new FileReader();
      reader.onload = ev => {
        setPreview(ev.target.result);
      };
      reader.readAsDataURL(file);
    });


    addBtn.addEventListener('click', async () => {
      if (!fileInput.files?.length) {
        alert('Выберите фотографию');
        return;
      }

      const formData = new FormData();
      formData.append('image', fileInput.files[0]);
      formData.append('action', isReplaceMode ? 'replace_photo' : 'add_photo');
      if (isReplaceMode) formData.append('id', selectedId);

      try {
        const res = await fetch('', { method: 'POST', body: formData });
        const data = await res.json();

        if (!data.success) {
          alert(data.message || 'Ошибка');
          return;
        }

        if (isReplaceMode) {
          if (selectedElement) {
            selectedElement.src = data.new_photo.url + '?t=' + Date.now();
          }
          alert('Фото заменено');
        } else {
          const item = document.createElement('div');
          item.className = 'gallery-item';
          item.innerHTML = `<img src="${data.new_photo.url}" data-id="${data.new_photo.id}" alt="Фото галереи">`;
          const promo = masonry.querySelector('.promo-box');
          masonry.insertBefore(item, promo || masonry.firstElementChild);
          alert('Фото добавлено');
        }

        resetAll();
      } catch (err) {
        console.error(err);
        alert('Ошибка соединения');
      }
    });


    deleteBtn.addEventListener('click', async () => {
      if (!selectedId || !confirm('Удалить навсегда?')) return;

      try {
        const res = await fetch('', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: `action=delete_photo&id=${selectedId}`
        });
        const data = await res.json();

        if (data.success) {
          selectedElement?.parentElement?.remove();
          resetAll();
          alert('Фото удалено');
        } else {
          alert(data.message || 'Ошибка удаления');
        }
      } catch (err) {
        alert('Ошибка сети');
      }
    });
  }

} else if (form) {

  // Календарь
  const daysContainer = document.getElementById('days');

  if (daysContainer) {
    const monthYear = document.getElementById('monthYear');
    const selectedDate = document.getElementById('selectedDate');
    const hiddenDate = document.getElementById('hiddenDate');
    const hiddenTime = document.getElementById('hiddenTime');
    const timeInput = document.getElementById('timeInput');
    const submitBtn = document.getElementById('submitBtn');
    const bookingForm = document.getElementById('bookingForm');

    const surnameInput = document.querySelector('[name="surname"]');
    const nameInput = document.querySelector('[name="name"]');
    const phoneInput = document.getElementById('phoneInput');

    let currentDate = new Date();
    const monthNames = ['ЯНВАРЯ', 'ФЕВРАЛЯ', 'МАРТА', 'АПРЕЛЯ', 'МАЯ', 'ИЮНЯ', 'ИЮЛЯ', 'АВГУСТА', 'СЕНТЯБРЯ', 'ОКТЯБРЯ', 'НОЯБРЯ', 'ДЕКАБРЯ'];
    const headerNames = ['ЯНВАРЬ', 'ФЕВРАЛЬ', 'МАРТ', 'АПРЕЛЬ', 'МАЙ', 'ИЮНЬ', 'ИЮЛЬ', 'АВГУСТ', 'СЕНТЯБРЬ', 'ОКТЯБРЬ', 'НОЯБРЬ', 'ДЕКАБРЬ'];

    document.getElementById('prevMonth')?.addEventListener('click', () => {
      currentDate.setMonth(currentDate.getMonth() - 1);
      renderCalendar();
    });

    document.getElementById('nextMonth')?.addEventListener('click', () => {
      currentDate.setMonth(currentDate.getMonth() + 1);
      renderCalendar();
    });

    timeInput?.addEventListener('change', () => {
      hiddenTime.value = timeInput.value.trim();
      checkForm();
    });

    //валидация
    const nameRegex = /^[А-Яа-яЁё]+$/;
    function onlyLetters(input) {
      input.addEventListener('input', () => {
        input.value = input.value.replace(/[^А-Яа-яЁё]/g, '');
        validateName(input);
        checkForm();
      });

      input.addEventListener('blur', () => {
        validateName(input);
        checkForm();
      });
    }

    function validateName(input) {
      if (!nameRegex.test(input.value) || input.value.length < 2) {
        input.classList.add('error');
        input.classList.remove('valid');
        return false;
      } else {
        input.classList.remove('error');
        input.classList.add('valid');
        return true;
      }
    }

    if (surnameInput) onlyLetters(surnameInput);
    if (nameInput) onlyLetters(nameInput);

    function renderCalendar() {
      const y = currentDate.getFullYear();
      const m = currentDate.getMonth();
      monthYear.textContent = `${headerNames[m]} ${y}`;

      daysContainer.innerHTML = '';
      const start = (new Date(y, m, 1).getDay() || 7) - 1;

      for (let i = 0; i < start; i++) {
        daysContainer.appendChild(document.createElement('div'));
      }

      const total = new Date(y, m + 1, 0).getDate();
      for (let d = 1; d <= total; d++) {
        const div = document.createElement('div');
        div.textContent = d;
        div.addEventListener('click', () => {
          document.querySelectorAll('.days div').forEach(el => el.classList.remove('selected'));
          div.classList.add('selected');

          const formatted = `${y}-${String(m + 1).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
          hiddenDate.value = formatted;
          selectedDate.textContent = `${d} ${monthNames[m]}`;
          selectedDate.classList.add('active');
          checkForm();
        });
        daysContainer.appendChild(div);
      }
    }

    function checkForm() {
      const validSurname = surnameInput && validateName(surnameInput);
      const validName = nameInput && validateName(nameInput);

      const filled =
        validSurname &&
        validName &&
        document.querySelector('[name="phone"]')?.value.trim().length > 16 &&
        document.querySelector('[name="email"]')?.value.trim() &&
        document.querySelector('[name="photographer"]')?.value &&
        document.querySelector('[name="service"]')?.value &&
        hiddenDate?.value &&
        hiddenTime?.value;

      if (submitBtn) {
        submitBtn.disabled = !filled;
        submitBtn.style.opacity = filled ? '1' : '0.6';
      }
    }

    document.querySelectorAll('input:not([type="hidden"]), select').forEach(el => {
      el.addEventListener('input', checkForm);
      el.addEventListener('change', checkForm);
    });

    if (phoneInput) {
      phoneInput.addEventListener('input', (e) => {
        let x = e.target.value.replace(/\D/g, '');

        if (x.startsWith('8')) x = '7' + x.slice(1);
        if (!x.startsWith('7')) x = '7' + x;

        x = x.substring(0, 11);

        let formatted = '+7';
        if (x.length > 1) formatted += ' (' + x.substring(1, 4);
        if (x.length >= 4) formatted += ') ' + x.substring(4, 7);
        if (x.length >= 7) formatted += '-' + x.substring(7, 9);
        if (x.length >= 9) formatted += '-' + x.substring(9, 11);

        e.target.value = formatted;
        checkForm();
      });

      phoneInput.addEventListener('focus', () => {
        if (phoneInput.value === '') phoneInput.value = '+7 (';
      });

      phoneInput.addEventListener('blur', () => {
        if (phoneInput.value === '+7 (') phoneInput.value = '';
      });
    }

    document.querySelector('.exit-btn')?.addEventListener('click', () => {
      window.location.href = '/';
    });

    const successModal = document.getElementById('successModal');
    if (successModal) {
      console.log('');
      console.log('', document.body.classList.contains('success'));

      if (document.body.classList.contains('success')) {
        console.log('');
        successModal.style.display = 'flex';


        if (bookingForm) bookingForm.reset();
        if (hiddenDate) hiddenDate.value = '';
        if (hiddenTime) hiddenTime.value = '';
        if (timeInput) timeInput.value = '';
        document.querySelectorAll('.days div').forEach(el => el.classList.remove('selected'));
        if (selectedDate) {
          selectedDate.textContent = '';
          selectedDate.classList.remove('active');
        }
        if (submitBtn) {
          submitBtn.disabled = true;
          submitBtn.style.opacity = '0.6';
        }
      }

      function closeAndRedirect() {
        window.location.href = '/';
      }

      document.getElementById('closeModalBtn')?.addEventListener('click', closeAndRedirect);
    }

    renderCalendar();
    checkForm();


  }


} else {

  const contactModal = document.getElementById('contactSuccessModal');
  const closeContactModal = document.getElementById('closeContactModal');
  const contactForm = document.getElementById('contactForm');

  // Показываем модалку только после успешной отправки
  if (contactModal && window.location.search.includes('success=1')) {
    contactModal.style.display = 'flex';

    // Очищаем форму
    if (contactForm) {
      contactForm.reset();
    }
  }

  // Закрытие модального окна
  if (closeContactModal && contactModal) {
    closeContactModal.addEventListener('click', function () {
      contactModal.style.display = 'none';
      history.replaceState(null, '', window.location.pathname);
    });

    contactModal.addEventListener('click', function (e) {
      if (e.target === contactModal) {
        contactModal.style.display = 'none';
        history.replaceState(null, '', window.location.pathname);
      }
    });
  }

  // Плюсы FAQ
  document.querySelectorAll('.faq-toggle').forEach(btn =>
    btn.addEventListener('click', () => btn.closest('.faq-item').classList.toggle('active'))
  );


  let menuIcon = document.querySelector('.menu-icon');
  let closeIcon = document.querySelector('.close-icon');
  let mobMenu = document.querySelector('.links');

  menuIcon.onclick = () => {
    mobMenu.classList.toggle('active');
    menuIcon.classList.toggle('active');
  }
  closeIcon.onclick = () => {
    mobMenu.classList.toggle('active');
    menuIcon.classList.toggle('active');
  }

  // Просмотр фото в галерее
  const modal = document.getElementById('imageModal');
  const modalImg = document.getElementById('modalImage');
  const closeBtn = document.querySelector('.image-viewer-close');
  const prevBtn = document.querySelector('.image-viewer-prev');
  const nextBtn = document.querySelector('.image-viewer-next');

  let currentIndex = 0;
  let allImages = [];

  const galleryImages = document.querySelectorAll('.masonry img, .gallery img, [data-gallery] img');
  allImages = Array.from(galleryImages)
    .filter(img => img.src)
    .map(img => img.src || img.dataset.src);

  galleryImages.forEach((img, index) => {
    img.addEventListener('click', (e) => {
      e.preventDefault();
      currentIndex = index;
      modalImg.src = allImages[currentIndex];
      modal.style.display = 'flex';
    });
  });

  function closeModal() {
    modal.style.display = 'none';
  }

  closeBtn.addEventListener('click', closeModal);

  modal.addEventListener('click', e => {
    if (e.target === modal) {
      closeModal();
    }
  });


  prevBtn.addEventListener('click', () => {
    currentIndex = (currentIndex - 1 + allImages.length) % allImages.length;
    modalImg.src = allImages[currentIndex];
  });

  nextBtn.addEventListener('click', () => {
    currentIndex = (currentIndex + 1) % allImages.length;
    modalImg.src = allImages[currentIndex];
  });

  let touchStartX = 0;

  modal.addEventListener('touchstart', e => {
    if (e.target === modal || e.target === modalImg) {
      touchStartX = e.changedTouches[0].screenX;
    }
  }, { passive: true });

  modal.addEventListener('touchend', e => {
    if (!touchStartX) return;

    const touchEndX = e.changedTouches[0].screenX;
    const diff = touchStartX - touchEndX;

    if (Math.abs(diff) > 60) {
      if (diff > 0) {
        currentIndex = (currentIndex + 1) % allImages.length;
      } else {
        currentIndex = (currentIndex - 1 + allImages.length) % allImages.length;
      }
      modalImg.src = allImages[currentIndex];
    }

    touchStartX = 0;
  }, { passive: true });



}

