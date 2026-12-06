import './bootstrap';
import SignaturePad from 'signature_pad';

document.addEventListener('alpine:init', () => {
    window.Alpine.data('signaturePad', () => ({
        pad: null,

        init() {
            const canvas = this.$refs.canvas;
            this.pad = new SignaturePad(canvas, {
                backgroundColor: 'rgba(255,255,255,0)',
                penColor: '#0f172a',
            });

            const resize = () => {
                const ratio = Math.max(window.devicePixelRatio || 1, 1);
                canvas.width = canvas.offsetWidth * ratio;
                canvas.height = canvas.offsetHeight * ratio;
                canvas.getContext('2d').scale(ratio, ratio);
                this.pad.clear();
            };

            resize();
            window.addEventListener('resize', resize);
        },

        clear() {
            this.pad?.clear();
        },

        dataUrl() {
            return this.pad && !this.pad.isEmpty() ? this.pad.toDataURL('image/png') : null;
        },
    }));
});
