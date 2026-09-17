import './bootstrap';

import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';

window.Alpine = Alpine;

Alpine.plugin(collapse);

Alpine.data('fileUpload', () => ({
    fileName: null,
    fileSize: null,
    previewUrl: null,
    handleChange(event) {
        const file = event.target.files && event.target.files[0];
        if (!file) {
            this.reset();
            return;
        }
        this.fileName = file.name;
        this.fileSize = this.formatBytes(file.size);
        if (file.type.startsWith('image/')) {
            if (this.previewUrl) URL.revokeObjectURL(this.previewUrl);
            this.previewUrl = URL.createObjectURL(file);
        }
    },
    reset() {
        if (this.previewUrl) URL.revokeObjectURL(this.previewUrl);
        this.fileName = null;
        this.fileSize = null;
        this.previewUrl = null;
    },
    formatBytes(bytes) {
        if (bytes === 0) return '0 KB';
        const k = 1024;
        const sizes = ['KB', 'MB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(1)) + ' ' + sizes[i];
    },
}));

Alpine.start();