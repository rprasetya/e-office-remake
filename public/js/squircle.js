// public/js/squircle.js
if (typeof registerPaint !== "undefined") {
    class SquirclePainter {
        static get inputProperties() {
            return ["--squircle-radius"];
        }

        paint(ctx, geom, properties) {
            const w = geom.width;
            const h = geom.height;
            // Parsing variable CSS menjadi angka
            const rawRadius = properties
                .get("--squircle-radius")
                .toString()
                .trim();
            // Hapus 'px' jika ada, lalu parse float
            const r = parseFloat(rawRadius.replace("px", "")) || 0;

            if (r === 0) {
                ctx.rect(0, 0, w, h);
                ctx.fill();
                return;
            }

            const radius = Math.min(r, w / 2, h / 2);
            ctx.beginPath();
            ctx.fillStyle = "#000";

            ctx.moveTo(radius, 0);
            ctx.lineTo(w - radius, 0);
            ctx.bezierCurveTo(w, 0, w, 0, w, radius);
            ctx.lineTo(w, h - radius);
            ctx.bezierCurveTo(w, h, w, h, w - radius, h);
            ctx.lineTo(radius, h);
            ctx.bezierCurveTo(0, h, 0, h, 0, h - radius);
            ctx.lineTo(0, radius);
            ctx.bezierCurveTo(0, 0, 0, 0, radius, 0);

            ctx.closePath();
            ctx.fill();
        }
    }
    registerPaint("squircle", SquirclePainter);
}
