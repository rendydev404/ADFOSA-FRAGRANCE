// Modal handling
export function initializeModal() {
    return {
        show: false,
        showModal() {
            this.show = true;
        },
        hideModal() {
            this.show = false;
        }
    }
}

// Form handling
export function initializeForm() {
    return {
        formData: {},
        resetForm() {
            this.formData = {};
        },
        submitForm() {
            // Handle form submission through Livewire
            this.$wire.emit('submitForm', this.formData);
        }
    }
}
