// Pilih metode pembayaran
const paymentMethods = document.querySelectorAll('.payment-method');
paymentMethods.forEach(method => {
    method.addEventListener('click', function() {
        paymentMethods.forEach(m => m.classList.remove('active'));
        this.classList.add('active');
        
        // Update form berdasarkan metode pembayaran yang dipilih
        updatePaymentForm(this.dataset.method);
    });
});

// Fungsi untuk update form berdasarkan metode pembayaran
function updatePaymentForm(method) {
    const cardNumberLabel = document.querySelector('label[for="card-number"]');
    const cardNumberInput = document.getElementById('card-number');
    
    switch(method) {
        case 'credit':
            cardNumberLabel.textContent = 'Nomor Kartu Kredit';
            cardNumberInput.placeholder = '1234 5678 9012 3456';
            break;
        case 'debit':
            cardNumberLabel.textContent = 'Nomor Kartu Debit';
            cardNumberInput.placeholder = '1234 5678 9012 3456';
            break;
        case 'ewallet':
            cardNumberLabel.textContent = 'Nomor E-Wallet';
            cardNumberInput.placeholder = '08XXXXXXXXXX';
            break;
    }
}

// Validasi form sederhana
function validateForm() {
    const name = document.getElementById('name').value;
    const email = document.getElementById('email').value;
    const phone = document.getElementById('phone').value;
    const cardNumber = document.getElementById('card-number').value;
    
    if (!name || !email || !phone || !cardNumber) {
        alert('Harap lengkapi semua field yang wajib diisi!');
        return false;
    }
    
    // Validasi email sederhana
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        alert('Format email tidak valid!');
        return false;
    }
    
    return true;
}

// Tampilkan modal konfirmasi
const payButton = document.getElementById('pay-button');
const modal = document.getElementById('confirmation-modal');
const confirmPayment = document.getElementById('confirm-payment');
const cancelPayment = document.getElementById('cancel-payment');

payButton.addEventListener('click', function(e) {
    e.preventDefault();
    
    if (validateForm()) {
        modal.style.display = 'flex';
    }
});

confirmPayment.addEventListener('click', function() {
    // Simulasi proses pembayaran
    showLoading();
    
    setTimeout(function() {
        modal.style.display = 'none';
        showSuccessMessage();
    }, 2000);
});

cancelPayment.addEventListener('click', function() {
    modal.style.display = 'none';
});

// Tutup modal jika klik di luar konten modal
window.addEventListener('click', function(event) {
    if (event.target === modal) {
        modal.style.display = 'none';
    }
});

// Fungsi untuk menampilkan loading
function showLoading() {
    const originalText = confirmPayment.textContent;
    confirmPayment.textContent = 'Memproses...';
    confirmPayment.disabled = true;
    
    // Reset setelah 2 detik (simulasi)
    setTimeout(function() {
        confirmPayment.textContent = originalText;
        confirmPayment.disabled = false;
    }, 2000);
}

// Fungsi untuk menampilkan pesan sukses
function showSuccessMessage() {
    const successModal = document.createElement('div');
    successModal.className = 'confirmation-modal';
    successModal.style.display = 'flex';
    successModal.innerHTML = `
        <div class="modal-content">
            <h2>✅ Pembayaran Berhasil!</h2>
            <p>Tiket Anda telah berhasil dipesan dan akan dikirim ke email:</p>
            <p><strong>${document.getElementById('email').value}</strong></p>
            <p>Terima kasih telah memesan tiket konser!</p>
            <div class="modal-buttons">
                <button class="modal-btn confirm-btn" id="close-success">Tutup</button>
            </div>
        </div>
    `;
    
    document.body.appendChild(successModal);
    
    // Tambahkan event listener untuk tombol tutup
    document.getElementById('close-success').addEventListener('click', function() {
        successModal.remove();
    });
}

// Format input nomor kartu
document.getElementById('card-number').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
    let formattedValue = '';
    
    for (let i = 0; i < value.length; i++) {
        if (i > 0 && i % 4 === 0) {
            formattedValue += ' ';
        }
        formattedValue += value[i];
    }
    
    e.target.value = formattedValue;
});

// Format input tanggal kadaluarsa
document.getElementById('expiry-date').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    
    if (value.length >= 2) {
        e.target.value = value.substring(0, 2) + '/' + value.substring(2, 4);
    } else {
        e.target.value = value;
    }
});

// Validasi input CVV (hanya angka, maksimal 3 digit)
document.getElementById('cvv').addEventListener('input', function(e) {
    e.target.value = e.target.value.replace(/\D/g, '').substring(0, 3);
});