
document.addEventListener('DOMContentLoaded', () => {

    class ConstellationAnimation {

        constructor(canvas) {
            this.canvas = canvas;
            this.ctx = canvas.getContext('2d');

            if (!this.ctx) return;

            this.position = [...canvas.classList]
                .find(className => className.startsWith('constellation-'))
                ?.replace('constellation-', '') || 'left-bottom';

            this.config = {
                'right-top': {
                    count: 9,
                    x: [0.20, 1],
                    y: [0, 0.75],
                    maxDistance: 170,
                    speed: 0.35
                },
                'right-bottom': {
                    count: 8,
                    x: [0.20, 1],
                    y: [0.25, 1],
                    maxDistance: 160,
                    speed: 0.30
                },
                'left-top': {
                    count: 9,
                    x: [0, 0.80],
                    y: [0, 0.75],
                    maxDistance: 170,
                    speed: 0.35
                },
                'left-bottom': {
                    count: 8,
                    x: [0, 0.80],
                    y: [0.25, 1],
                    maxDistance: 160,
                    speed: 0.30
                },
                'top-center': {
                    count: 10,
                    x: [0.15, 0.85],
                    y: [0, 0.65],
                    maxDistance: 150,
                    speed: 0.28
                },
                'center': {
                    count: 12,
                    x: [0.10, 0.90],
                    y: [0.10, 0.90],
                    maxDistance: 155,
                    speed: 0.25
                },
                'bottom-center': {
                    count: 10,
                    x: [0.15, 0.85],
                    y: [0.35, 1],
                    maxDistance: 150,
                    speed: 0.28
                }
            };

            this.settings = this.config[this.position] || this.config['left-bottom'];

            this.nodes = [];
            this.width = 0;
            this.height = 0;
            this.dpr = 1;
            this.animationFrame = null;
            this.initialized = false;

            // Observe actual canvas/container size changes
            this.resizeObserver = new ResizeObserver(() => {
                this.resizeCanvas();
            });

            this.resizeObserver.observe(this.canvas);

            if (this.canvas.parentElement) {
                this.resizeObserver.observe(this.canvas.parentElement);
            }

            // Initial rendering after browser layout calculation
            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    this.resizeCanvas();
                    this.createNodes();
                    this.initialized = true;
                    this.animate();
                });
            });

            // Handle window resizing
            window.addEventListener('resize', () => {
                this.resizeCanvas();
            });

            // Handle display/DPI changes
            if (window.matchMedia) {
                this.dpiQuery = window.matchMedia(
                    `(resolution: ${window.devicePixelRatio || 1}dppx)`
                );

                this.dpiQuery.addEventListener('change', () => {
                    this.resizeCanvas();
                });
            }
        }

        random(min, max) {
            return min + Math.random() * (max - min);
        }

        resizeCanvas() {

            const rect = this.canvas.getBoundingClientRect();

            if (!rect.width || !rect.height) return;

            const newWidth = rect.width;
            const newHeight = rect.height;

            const newDpr = Math.min(
                window.devicePixelRatio || 1,
                3
            );

            const sizeChanged =
                Math.abs(this.width - newWidth) > 0.5 ||
                Math.abs(this.height - newHeight) > 0.5;

            const resolutionChanged = this.dpr !== newDpr;

            if (!sizeChanged && !resolutionChanged) return;

            this.width = newWidth;
            this.height = newHeight;
            this.dpr = newDpr;

            // Set high-resolution canvas dimensions
            const pixelWidth = Math.round(this.width * this.dpr);
            const pixelHeight = Math.round(this.height * this.dpr);

            if (
                this.canvas.width !== pixelWidth ||
                this.canvas.height !== pixelHeight
            ) {
                this.canvas.width = pixelWidth;
                this.canvas.height = pixelHeight;
            }

            // Reset canvas transformation
            this.ctx.setTransform(
                this.dpr,
                0,
                0,
                this.dpr,
                0,
                0
            );

            // Reposition nodes only when actual size changes
            if (sizeChanged && this.initialized) {
                this.createNodes();
            }
        }

        createNodes() {

            const config = this.settings;

            this.nodes = [];

            for (let i = 0; i < config.count; i++) {

                this.nodes.push({

                    x: this.random(
                        this.width * config.x[0],
                        this.width * config.x[1]
                    ),

                    y: this.random(
                        this.height * config.y[0],
                        this.height * config.y[1]
                    ),

                    vx: (Math.random() - 0.5) * config.speed,
                    vy: (Math.random() - 0.5) * config.speed,

                    radius: this.random(1.6, 3.6)

                });

            }
        }

        updateNodes() {

            const config = this.settings;

            const minX = this.width * config.x[0];
            const maxX = this.width * config.x[1];

            const minY = this.height * config.y[0];
            const maxY = this.height * config.y[1];

            this.nodes.forEach(node => {

                node.x += node.vx;
                node.y += node.vy;

                if (node.x < minX || node.x > maxX) {

                    node.vx *= -1;

                    node.x = Math.max(
                        minX,
                        Math.min(maxX, node.x)
                    );

                }

                if (node.y < minY || node.y > maxY) {

                    node.vy *= -1;

                    node.y = Math.max(
                        minY,
                        Math.min(maxY, node.y)
                    );

                }

            });
        }

        drawNodes() {

            const ctx = this.ctx;

            this.nodes.forEach(node => {

                ctx.beginPath();

                ctx.arc(
                    node.x,
                    node.y,
                    node.radius,
                    0,
                    Math.PI * 2
                );

                ctx.fillStyle = '#ab8139';
                ctx.fill();

            });
        }

        drawConnections() {

            const ctx = this.ctx;
            const maxDistance = this.settings.maxDistance;

            for (let i = 0; i < this.nodes.length; i++) {

                for (let j = i + 1; j < this.nodes.length; j++) {

                    const dx = this.nodes[i].x - this.nodes[j].x;
                    const dy = this.nodes[i].y - this.nodes[j].y;

                    const distance = Math.sqrt(
                        dx * dx + dy * dy
                    );

                    if (distance < maxDistance) {

                        const opacity =
                            0.18 * (1 - distance / maxDistance);

                        ctx.beginPath();

                        ctx.moveTo(
                            this.nodes[i].x,
                            this.nodes[i].y
                        );

                        ctx.lineTo(
                            this.nodes[j].x,
                            this.nodes[j].y
                        );

                        ctx.strokeStyle =
                            `rgba(0, 0, 0, ${opacity})`;

                        ctx.lineWidth = 0.85;
                        ctx.stroke();

                    }
                }
            }
        }

        animate() {

            if (!this.initialized) return;

            const ctx = this.ctx;

            ctx.clearRect(
                0,
                0,
                this.width,
                this.height
            );

            this.updateNodes();

            this.drawConnections();
            this.drawNodes();

            this.animationFrame = requestAnimationFrame(
                () => this.animate()
            );
        }

    }

    // Initialize all constellation canvases
    document.querySelectorAll(
        'canvas[class*="constellation-"]'
    ).forEach(canvas => {

        new ConstellationAnimation(canvas);

    });

});
