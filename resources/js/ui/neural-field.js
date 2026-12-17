/**
 * Neural Field — an interactive canvas of drifting "neurons" whose synapses light up
 * near the cursor, with signal pulses travelling along active connections.
 *
 * Performance guards: DPR capped at 2, node count scales with area, rendering pauses
 * when the canvas is off-screen or the tab is hidden, and a single static frame is
 * drawn for users who prefer reduced motion.
 */
const LINK_DISTANCE = 140;
const POINTER_RADIUS = 190;

export function initNeuralFields() {
    document.querySelectorAll('canvas[data-neural-field]').forEach((canvas) => createField(canvas));
}

function createField(canvas) {
    const context = canvas.getContext('2d');
    if (!context) {
        return;
    }

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const pointer = { x: -9999, y: -9999, active: false };
    let nodes = [];
    let pulses = [];
    let width = 0;
    let height = 0;
    let frameId = null;
    let isVisible = true;
    let lastTime = performance.now();

    function resize() {
        const rect = canvas.getBoundingClientRect();
        const ratio = Math.min(window.devicePixelRatio || 1, 2);
        width = rect.width;
        height = rect.height;
        canvas.width = Math.round(width * ratio);
        canvas.height = Math.round(height * ratio);
        context.setTransform(ratio, 0, 0, ratio, 0, 0);
        seed();
    }

    function seed() {
        const target = Math.round(Math.min(110, Math.max(36, (width * height) / 15000)));
        nodes = Array.from({ length: target }, () => ({
            x: Math.random() * width,
            y: Math.random() * height,
            vx: (Math.random() - 0.5) * 0.22,
            vy: (Math.random() - 0.5) * 0.22,
            radius: Math.random() * 1.4 + 0.6,
            phase: Math.random() * Math.PI * 2,
        }));
        pulses = [];
    }

    function spawnPulse() {
        if (nodes.length < 2 || pulses.length > 14) {
            return;
        }

        const from = nodes[Math.floor(Math.random() * nodes.length)];
        let best = null;
        let bestDistance = Infinity;

        for (const candidate of nodes) {
            if (candidate === from) {
                continue;
            }
            const distance = Math.hypot(candidate.x - from.x, candidate.y - from.y);
            if (distance < LINK_DISTANCE && distance > 30 && distance < bestDistance) {
                best = candidate;
                bestDistance = distance;
            }
        }

        if (best) {
            pulses.push({ from, to: best, progress: 0, speed: 0.012 + Math.random() * 0.012 });
        }
    }

    function step(delta) {
        for (const node of nodes) {
            node.x += node.vx * delta;
            node.y += node.vy * delta;
            node.phase += 0.02 * delta;

            if (pointer.active) {
                const dx = pointer.x - node.x;
                const dy = pointer.y - node.y;
                const distance = Math.hypot(dx, dy);
                if (distance < POINTER_RADIUS && distance > 1) {
                    const force = (1 - distance / POINTER_RADIUS) * 0.035;
                    node.x += dx * force * 0.06 * delta;
                    node.y += dy * force * 0.06 * delta;
                }
            }

            if (node.x < -20) node.x = width + 20;
            if (node.x > width + 20) node.x = -20;
            if (node.y < -20) node.y = height + 20;
            if (node.y > height + 20) node.y = -20;
        }

        if (Math.random() < 0.08 * delta) {
            spawnPulse();
        }

        pulses = pulses.filter((pulse) => {
            pulse.progress += pulse.speed * delta;
            return pulse.progress < 1;
        });
    }

    function draw() {
        context.clearRect(0, 0, width, height);

        for (let i = 0; i < nodes.length; i++) {
            const a = nodes[i];
            for (let j = i + 1; j < nodes.length; j++) {
                const b = nodes[j];
                const dx = a.x - b.x;
                const dy = a.y - b.y;
                const distanceSquared = dx * dx + dy * dy;
                if (distanceSquared > LINK_DISTANCE * LINK_DISTANCE) {
                    continue;
                }

                const distance = Math.sqrt(distanceSquared);
                let alpha = (1 - distance / LINK_DISTANCE) * 0.16;

                if (pointer.active) {
                    const midX = (a.x + b.x) / 2;
                    const midY = (a.y + b.y) / 2;
                    const pointerDistance = Math.hypot(pointer.x - midX, pointer.y - midY);
                    if (pointerDistance < POINTER_RADIUS) {
                        alpha += (1 - pointerDistance / POINTER_RADIUS) * 0.42;
                    }
                }

                context.strokeStyle = `rgba(140, 146, 255, ${alpha.toFixed(3)})`;
                context.lineWidth = 0.7;
                context.beginPath();
                context.moveTo(a.x, a.y);
                context.lineTo(b.x, b.y);
                context.stroke();
            }
        }

        for (const node of nodes) {
            const glow = 0.45 + Math.sin(node.phase) * 0.25;
            context.fillStyle = `rgba(210, 214, 255, ${glow.toFixed(3)})`;
            context.beginPath();
            context.arc(node.x, node.y, node.radius, 0, Math.PI * 2);
            context.fill();
        }

        for (const pulse of pulses) {
            const x = pulse.from.x + (pulse.to.x - pulse.from.x) * pulse.progress;
            const y = pulse.from.y + (pulse.to.y - pulse.from.y) * pulse.progress;
            const gradient = context.createRadialGradient(x, y, 0, x, y, 7);
            gradient.addColorStop(0, 'rgba(20, 198, 224, 0.95)');
            gradient.addColorStop(1, 'rgba(20, 198, 224, 0)');
            context.fillStyle = gradient;
            context.beginPath();
            context.arc(x, y, 7, 0, Math.PI * 2);
            context.fill();
        }
    }

    function loop(now) {
        const delta = Math.min((now - lastTime) / 16.667, 3);
        lastTime = now;
        step(delta);
        draw();
        frameId = requestAnimationFrame(loop);
    }

    function start() {
        if (frameId === null && isVisible && !document.hidden && !reduceMotion) {
            lastTime = performance.now();
            frameId = requestAnimationFrame(loop);
        }
    }

    function stop() {
        if (frameId !== null) {
            cancelAnimationFrame(frameId);
            frameId = null;
        }
    }

    const host = canvas.parentElement ?? canvas;
    host.addEventListener('pointermove', (event) => {
        const rect = canvas.getBoundingClientRect();
        pointer.x = event.clientX - rect.left;
        pointer.y = event.clientY - rect.top;
        pointer.active = true;
    }, { passive: true });
    host.addEventListener('pointerleave', () => {
        pointer.active = false;
    });

    new IntersectionObserver((entries) => {
        isVisible = entries[0]?.isIntersecting ?? true;
        isVisible ? start() : stop();
    }).observe(canvas);

    document.addEventListener('visibilitychange', () => (document.hidden ? stop() : start()));

    let resizeTimer = null;
    new ResizeObserver(() => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => {
            resize();
            if (reduceMotion) {
                draw();
            }
        }, 120);
    }).observe(canvas);

    resize();
    if (reduceMotion) {
        draw();
    } else {
        canvas.classList.add('is-live');
        start();
    }
}
