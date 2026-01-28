document.addEventListener("DOMContentLoaded", () => {
    const costInput = document.getElementById("approved-cost");
    const durationInput = document.getElementById("duration-months");
    const MAX_VALUE = 999_999_999_999.99; // ₱999 billion
    // Add PHP prefix when focused
    costInput.addEventListener("focus", function() {
        if (!this.value.startsWith("PHP")) {
            this.value = "PHP " + (this.value);
        }
    });

    // Allow only numbers for duration
    durationInput.addEventListener("input", function() {
        // Allow only numbers
        this.value = this.value.replace(/[^0-9]/g, '');
    });
    // Remove ₱ if empty or 0
    costInput.addEventListener("blur", function() {
        let clean = this.value.replace(/[PHP ,]/g, '');
        if (clean === "0" || clean === "" || this.value === "PHP ") {
            this.value = "";
            return;
        }
        // Auto format to 2 decimal places
        let num = parseFloat(clean);
        if (!isNaN(num)) {
            this.value = "PHP " + num.toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }
    });
    // Restrict and format as user types
    costInput.addEventListener("input", function(e) {
        let cursorPos = this.selectionStart;
        let originalLength = this.value.length;
        // Remove ₱ and commas for raw input
        let rawValue = this.value.replace(/[₱,]/g, '');
        // Allow only numbers and one dot
        let filtered = rawValue.replace(/[^0-9.]/g, '');
        filtered = filtered.replace(/(\..*?)\..*/g, '$1'); // only one dot
        if (filtered.startsWith('.')) filtered = '0' + filtered;
        // Check if exceeds max value — if yes, revert to previous value
        let numericValue = parseFloat(filtered) || 0;
        if (numericValue > MAX_VALUE) {
            this.value = this.dataset.lastValidValue || 'PHP ';
            return;
        }
        // Split integer and decimal
        let [whole, decimal] = filtered.split('.');
        whole = whole.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        let formatted = 'PHP ' + whole + (decimal !== undefined ? '.' + decimal.slice(0, 2) : '');
        // Save valid formatted value for reference
        this.dataset.lastValidValue = formatted;
        this.value = formatted;
        // Maintain cursor position
        let newLength = this.value.length;
        this.selectionStart = this.selectionEnd = cursorPos + (newLength - originalLength);
    });
    // Remove ₱ and commas before submitting
    costInput.closest('form').addEventListener('submit', function() {
        costInput.value = costInput.value.replace(/[PHP,]/g, '');
    });
});