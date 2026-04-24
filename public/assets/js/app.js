const ready = (callback) => {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', callback, { once: true });
        return;
    }
    callback();
};

ready(() => {
    document.querySelectorAll('[data-confirm]').forEach((element) => {
        element.addEventListener('click', (event) => {
            if (!window.confirm(element.dataset.confirm || 'Подтвердите действие')) {
                event.preventDefault();
            }
        });
    });

    document.querySelectorAll('[data-count]').forEach((field) => {
        const counter = field.parentElement?.querySelector('.char-count');
        const limit = Number(field.dataset.count || 0);
        if (!counter || !limit) {
            return;
        }

        const update = () => {
            const length = field.value.length;
            counter.textContent = `${length}/${limit}`;
            counter.style.color = length > limit ? '#9d3f35' : '';
        };

        field.addEventListener('input', update);
        update();
    });

    document.querySelectorAll('[data-image-input]').forEach((input) => {
        input.addEventListener('change', () => {
            const previewWrap = input.closest('.form-grid')?.querySelector('[data-image-preview-wrap]');
            const preview = previewWrap?.querySelector('[data-image-preview]');
            const file = input.files?.[0];
            if (!preview || !file) {
                return;
            }

            const objectUrl = URL.createObjectURL(file);
            preview.src = objectUrl;
            preview.hidden = false;
            previewWrap.classList.remove('cover-preview-empty');
        });
    });

    initThreeCity();
});

async function initThreeCity() {
    const container = document.querySelector('[data-three-city]');
    if (!container) {
        return;
    }

    try {
        const THREE = await import('https://cdn.jsdelivr.net/npm/three@0.165.0/build/three.module.js');

        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(36, 1, 0.1, 100);
        camera.position.set(9, 8, 12);
        camera.lookAt(0, 0, 0);

        const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
        renderer.outputColorSpace = THREE.SRGBColorSpace;
        container.appendChild(renderer.domElement);
        container.classList.add('is-rendered');

        const group = new THREE.Group();
        scene.add(group);

        const baseMaterial = new THREE.MeshStandardMaterial({
            color: 0xffffff,
            roughness: 0.72,
            metalness: 0.08,
            transparent: true,
            opacity: 0.82,
        });
        const edgeMaterial = new THREE.LineBasicMaterial({ color: 0x151515, transparent: true, opacity: 0.52 });
        const accentMaterial = new THREE.LineBasicMaterial({ color: 0x295f57, transparent: true, opacity: 0.85 });

        const plan = [
            [-4.2, -2.6, 1.1, 2.4, 1.0],
            [-2.4, -1.5, 1.4, 4.6, 1.2],
            [-0.4, -2.1, 1.9, 2.9, 0.9],
            [1.8, -1.4, 1.2, 5.2, 1.4],
            [3.6, -2.5, 1.4, 3.2, 1.1],
            [-3.7, 0.8, 1.8, 3.4, 1.3],
            [-1.2, 0.9, 1.2, 6.2, 1.2],
            [1.0, 1.2, 1.8, 3.6, 1.0],
            [3.2, 0.9, 1.3, 4.4, 1.6],
        ];

        plan.forEach(([x, z, width, height, depth], index) => {
            const geometry = new THREE.BoxGeometry(width, height, depth);
            const mesh = new THREE.Mesh(geometry, baseMaterial);
            mesh.position.set(x, height / 2, z);
            group.add(mesh);

            const edges = new THREE.LineSegments(new THREE.EdgesGeometry(geometry), index % 3 === 0 ? accentMaterial : edgeMaterial);
            edges.position.copy(mesh.position);
            group.add(edges);
        });

        const ground = new THREE.GridHelper(12, 12, 0x295f57, 0xbfc4c7);
        ground.position.y = -0.01;
        group.add(ground);

        scene.add(new THREE.HemisphereLight(0xffffff, 0xcfd4d7, 1.6));
        const keyLight = new THREE.DirectionalLight(0xffffff, 2.2);
        keyLight.position.set(5, 8, 4);
        scene.add(keyLight);

        const pointer = { x: 0, y: 0 };
        container.addEventListener('pointermove', (event) => {
            const rect = container.getBoundingClientRect();
            pointer.x = (event.clientX - rect.left) / rect.width - 0.5;
            pointer.y = (event.clientY - rect.top) / rect.height - 0.5;
        });

        const resize = () => {
            const width = Math.max(320, container.clientWidth);
            const height = Math.max(320, container.clientHeight);
            renderer.setSize(width, height, false);
            camera.aspect = width / height;
            camera.updateProjectionMatrix();
        };

        const observer = new ResizeObserver(resize);
        observer.observe(container);
        resize();

        const animate = () => {
            group.rotation.y += 0.0022;
            group.rotation.x += (pointer.y * 0.08 - group.rotation.x) * 0.035;
            group.rotation.z += (pointer.x * 0.05 - group.rotation.z) * 0.035;
            renderer.render(scene, camera);
            requestAnimationFrame(animate);
        };

        animate();
    } catch (error) {
        container.classList.add('is-fallback');
    }
}
