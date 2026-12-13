import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();


// =============================================
// 1. EFEITO DE SCANNER NO TÍTULO AO PASSAR O MOUSE
// =============================================
document.querySelectorAll('.ark-title').forEach(title => {
    title.addEventListener('mousemove', (e) => {
        const rect = title.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        const centerX = rect.width / 2;
        const centerY = rect.height / 2;
        const rotateX = ((y - centerY) / centerY) * 5; // -5deg a 5deg
        const rotateY = ((x - centerX) / centerX) * 5;
        title.style.transform = `perspective(1000px) rotateX(${-rotateX}deg) rotateY(${rotateY}deg) translateY(-5px)`;
    });
    title.addEventListener('mouseleave', () => {
        title.style.transform = '';
    });
});

// =============================================
// 2. PARTÍCULAS: removidas daqui. O layout já tinha um canvas próprio e as
//    duas animações rodavam juntas. Agora existe uma só, otimizada, em
//    public/js/ark-core.js
// =============================================

// =============================================
// 3. ANIMAÇÃO DE ROLAGEM DO DADO (APERFEIÇOADA)
// =============================================
window.rolarDado = function(tipo = 'd20', callback = null) {
    const overlay = document.getElementById('animacaoDado');
    const resultadoDiv = overlay.querySelector('#dadoResultado') || overlay.querySelector('div:first-child');
    const audio = document.getElementById('somDado');
    
    if (!overlay) return;
    
    overlay.style.display = 'block';
    if (audio) {
        audio.currentTime = 0;
        audio.play().catch(e => console.log('Audio não pôde ser reproduzido'));
    }
    
    let count = 0;
    const maxCount = 15;
    const interval = setInterval(() => {
        const fakeResult = Math.floor(Math.random() * (tipo === 'd20' ? 20 : 6)) + 1;
        resultadoDiv.textContent = `🎲 ${fakeResult}`;
        count++;
        if (count >= maxCount) {
            clearInterval(interval);
            const finalResult = Math.floor(Math.random() * (tipo === 'd20' ? 20 : 6)) + 1;
            resultadoDiv.textContent = `✨ ${finalResult} ✨`;
            resultadoDiv.style.color = '#b6fff3';
            resultadoDiv.style.textShadow = '0 0 15px #00f2ff';
            
            setTimeout(() => {
                overlay.style.display = 'none';
                resultadoDiv.style.color = '';
                resultadoDiv.style.textShadow = '';
                if (callback) callback(finalResult);
            }, 1500);
        }
    }, 80);
};

// =============================================
// 4. Animação de entrada dos cards: movida para public/js/ark-core.js
// =============================================
