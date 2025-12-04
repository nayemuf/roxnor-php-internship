<?php ob_start(); ?>

<div class="card">
    <h2>Submission Form</h2>
    <div id="globalMessage"></div>
    
    <form id="submissionForm" novalidate>
        <div class="form-group">
            <label for="amount">Amount *</label>
            <input type="number" name="amount" id="amount" placeholder="Enter amount" required>
            <div class="invalid-feedback"></div>
            <small>Numbers only</small>
        </div>

        <div class="form-group">
            <label for="buyer">Buyer *</label>
            <input type="text" name="buyer" id="buyer" maxlength="20" placeholder="Buyer name" required>
            <div class="invalid-feedback"></div>
            <small>Text, spaces, numbers, max 20 chars</small>
        </div>

        <div class="form-group">
            <label for="receipt_id">Receipt ID *</label>
            <input type="text" name="receipt_id" id="receipt_id" placeholder="Receipt ID" required>
            <div class="invalid-feedback"></div>
            <small>Text only (letters)</small>
        </div>

        <div class="form-group">
            <label>Items *</label>
            <div id="itemsContainer">
                <div class="item-input">
                    <input type="text" name="items[]" class="item-field" placeholder="Item name" required>
                    <button type="button" class="btn-danger" onclick="removeItem(this)">✕</button>
                </div>
            </div>
            <div class="invalid-feedback" id="itemsError"></div>
            <button type="button" class="btn-secondary" onclick="addItem()" style="margin-top: 0.5rem; width: auto;">+ Add Item</button>
            <small>Text only</small>
        </div>

        <div class="form-group">
            <label for="buyer_email">Buyer Email *</label>
            <input type="email" name="buyer_email" id="buyer_email" placeholder="example@email.com" required>
            <div class="invalid-feedback"></div>
        </div>

        <div class="form-group">
            <label for="note">Note *</label>
            <textarea name="note" id="note" rows="3" placeholder="Enter note..." required></textarea>
            <div class="invalid-feedback"></div>
            <small>Max 30 words</small>
        </div>

        <div class="form-group">
            <label for="city">City *</label>
            <input type="text" name="city" id="city" placeholder="City name" required>
            <div class="invalid-feedback"></div>
            <small>Text and spaces only</small>
        </div>

        <div class="form-group">
            <label for="phone">Phone *</label>
            <div class="phone-group">
                <span class="phone-prefix">880</span>
                <input type="text" name="phone" id="phone" placeholder="1XXXXXXXX" required>
            </div>
            <div class="invalid-feedback"></div>
            <small>Numbers only</small>
        </div>

        <button type="submit">Submit Submission</button>
    </form>
</div>

<script>
function addItem() {
    const container = document.getElementById('itemsContainer');
    const div = document.createElement('div');
    div.className = 'item-input';
    div.innerHTML = `
        <input type="text" name="items[]" class="item-field" placeholder="Item name" required>
        <button type="button" class="btn-danger" onclick="removeItem(this)">✕</button>
    `;
    container.appendChild(div);
}

function removeItem(btn) {
    const container = document.getElementById('itemsContainer');
    if (container.children.length > 1) {
        btn.parentElement.remove();
    }
}

function showError(input, message) {
    input.classList.add('is-invalid');
    const feedback = input.parentElement.querySelector('.invalid-feedback') || input.nextElementSibling;
    if (feedback && feedback.classList.contains('invalid-feedback')) {
        feedback.textContent = message;
        feedback.style.display = 'block';
    }
}

function clearErrors() {
    document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    document.querySelectorAll('.invalid-feedback').forEach(el => el.style.display = 'none');
    document.getElementById('globalMessage').innerHTML = '';
}

document.getElementById('submissionForm').addEventListener('submit', function(e) {
    e.preventDefault();
    clearErrors();
    
    let hasError = false;

    // Frontend Validation
    const amount = document.getElementById('amount');
    const buyer = document.getElementById('buyer');
    const receipt_id = document.getElementById('receipt_id');
    const buyer_email = document.getElementById('buyer_email');
    const note = document.getElementById('note');
    const city = document.getElementById('city');
    const phone = document.getElementById('phone');
    const itemFields = document.querySelectorAll('.item-field');

    if (!/^\d+$/.test(amount.value)) {
        showError(amount, 'Amount must be numbers only');
        hasError = true;
    }

    if (!/^[a-zA-Z0-9 ]{1,20}$/.test(buyer.value)) {
        showError(buyer, 'Buyer must be text, spaces, numbers, max 20 chars');
        hasError = true;
    }

    if (!/^[a-zA-Z]+$/.test(receipt_id.value)) {
        showError(receipt_id, 'Receipt ID must be text only (letters)');
        hasError = true;
    }

    let itemsValid = true;
    itemFields.forEach(field => {
        if (!/^[a-zA-Z ]+$/.test(field.value)) {
            field.classList.add('is-invalid');
            itemsValid = false;
        }
    });
    if (!itemsValid) {
        const itemsError = document.getElementById('itemsError');
        itemsError.textContent = 'All items must be text only';
        itemsError.style.display = 'block';
        hasError = true;
    }

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(buyer_email.value)) {
        showError(buyer_email, 'Invalid email address');
        hasError = true;
    }

    const wordCount = note.value.trim().split(/\s+/).length;
    if (wordCount > 30) {
        showError(note, 'Note must not exceed 30 words');
        hasError = true;
    }

    if (!/^[a-zA-Z ]+$/.test(city.value)) {
        showError(city, 'City must be text and spaces only');
        hasError = true;
    }

    if (!/^\d+$/.test(phone.value)) {
        // Find the phone input's container's sibling or parent for error
        // Since phone is inside .phone-group, the feedback is after .phone-group
        const phoneGroup = phone.closest('.phone-group');
        const feedback = phoneGroup.nextElementSibling;
        phone.classList.add('is-invalid');
        if (feedback && feedback.classList.contains('invalid-feedback')) {
            feedback.textContent = 'Phone must be numbers only';
            feedback.style.display = 'block';
        }
        hasError = true;
    }

    if (hasError) return;

    // Prepare data
    const formData = new FormData(this);
    formData.set('phone', '880' + phone.value);

    fetch('/submission', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('globalMessage').innerHTML = '<div class="alert alert-success">' + data.message + '</div>';
            this.reset();
            window.scrollTo(0, 0);
        } else {
            if (data.errors) {
                // Handle field specific errors from backend
                for (const [field, msg] of Object.entries(data.errors)) {
                    if (field === 'items') {
                        const itemsError = document.getElementById('itemsError');
                        itemsError.textContent = msg;
                        itemsError.style.display = 'block';
                    } else {
                        const input = document.getElementById(field);
                        if (input) {
                            if (field === 'phone') {
                                const phoneGroup = input.closest('.phone-group');
                                const feedback = phoneGroup.nextElementSibling;
                                input.classList.add('is-invalid');
                                if (feedback) {
                                    feedback.textContent = msg;
                                    feedback.style.display = 'block';
                                }
                            } else {
                                showError(input, msg);
                            }
                        }
                    }
                }
            } else {
                document.getElementById('globalMessage').innerHTML = '<div class="alert alert-error">' + data.message + '</div>';
            }
            window.scrollTo(0, 0);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('globalMessage').innerHTML = '<div class="alert alert-error">An error occurred. Please try again.</div>';
    });
});
</script>

<?php 
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>