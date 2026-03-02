document.addEventListener('DOMContentLoaded', function() {
  // Form elements
  const form = document.querySelector('.student-form');
  const nameInput = document.getElementById('name');
  const gradeSelect = document.getElementById('grade');
  const sectionSelect = document.getElementById('section');
  const subjectSelect = document.getElementById('subject');
  const searchButton = document.querySelector('.search-button');
  const cards = document.querySelectorAll('.card');

  // Form validation (only if elements exist)
  function validateForm() {
    if (!nameInput || !gradeSelect || !sectionSelect || !subjectSelect) {
      return false;
    }
    const name = nameInput.value.trim();
    const grade = gradeSelect.value;
    const section = sectionSelect.value;
    const subject = subjectSelect.value;

    if (!name || !grade || !section || !subject) {
      return false;
    }
    return true;
  }

  // Update button state based on form validation (only if button exists)
  function updateButtonState() {
    if (!searchButton) return;
    
    if (validateForm()) {
      searchButton.style.opacity = '1';
      searchButton.disabled = false;
    } else {
      searchButton.style.opacity = '0.7';
      searchButton.disabled = true;
    }
  }

  // Add event listeners for form inputs (only if elements exist)
  [nameInput, gradeSelect, sectionSelect, subjectSelect].forEach(input => {
    if (input) {
      input.addEventListener('input', updateButtonState);
      input.addEventListener('change', updateButtonState);
    }
  });

  // Form submission (only if form exists)
  if (form) {
    form.addEventListener('submit', function(e) {
      e.preventDefault();
      
      if (!validateForm()) {
        alert('يرجى ملء جميع الحقول المطلوبة');
        return;
      }

      // Simulate search process
      if (searchButton) {
        searchButton.textContent = 'جاري البحث...';
        searchButton.disabled = true;
        
        setTimeout(() => {
          alert('تم البحث بنجاح! سيتم عرض النتائج قريباً.');
          searchButton.textContent = 'بحث';
          updateButtonState();
        }, 2000);
      }
    });
  }

  // Card click handlers (only if cards exist)
  if (cards && cards.length > 0) {
    cards.forEach((card, index) => {
      card.addEventListener('click', function() {
        const cardTexts = [
          'تنبيهات ادارية',
          'قرار رقم (١) التابع للتعليم العام',
          'وثيقة المرحلة الابتدائية',
          'المواعيد'
        ];
        
        alert(`تم النقر على: ${cardTexts[index]}`);
      });
    });
  }

  // Initialize button state (only if elements exist)
  if (nameInput && gradeSelect && sectionSelect && subjectSelect && searchButton) {
    updateButtonState();
  }

  // Add hover effects for interactive elements
  const interactiveElements = document.querySelectorAll('.card, .search-button, select, input');
  
  interactiveElements.forEach(element => {
    element.addEventListener('mouseenter', function() {
      this.style.transition = 'all 0.3s ease';
    });
  });

  // Custom select styling for better UX
  const selects = document.querySelectorAll('select');
  selects.forEach(select => {
    select.addEventListener('focus', function() {
      this.parentElement.style.borderColor = '#04273F';
    });
    
    select.addEventListener('blur', function() {
      this.parentElement.style.borderColor = '#E5E5E5';
    });
  });

  // Input focus styling (only if input exists)
  if (nameInput) {
    nameInput.addEventListener('focus', function() {
      if (this.parentElement) {
        this.parentElement.style.borderColor = '#04273F';
      }
    });
    
    nameInput.addEventListener('blur', function() {
      if (this.parentElement) {
        this.parentElement.style.borderColor = '#E5E5E5';
      }
    });
  }
});
