import qrcode from './vendor/qrcode-generator/qrcode.js';

const image = document.getElementById('twofactor-enrollment-qr');
if (image && image.dataset.enrollment) {
    const qr = qrcode(0, 'M');
    qr.addData(image.dataset.enrollment);
    delete image.dataset.enrollment;
    qr.make();
    image.src = qr.createDataURL(5);
    image.hidden = false;
}
