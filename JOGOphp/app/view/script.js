
let jogadoresDescobertos = new Set();
const totalJogadores = 11;
const CONTROLLER_URL = '../controller/controller.php';


const form = document.getElementById('form-jogador');
const input = document.getElementById('input-nome');
const msg = document.getElementById('mensagem');
const contador = document.getElementById('acertos');
const modal = document.getElementById('modal-vitoria');


document.addEventListener('DOMContentLoaded', () => {
    reiniciar();
    form.addEventListener('submit', e => { e.preventDefault(); tentar(); });
    input.addEventListener('keypress', e => e.key === 'Enter' && (e.preventDefault(), tentar()));
});

const reiniciar = () => {
    jogadoresDescobertos.clear();
    atualizarContador(); esconderModal(); limparMsg();
    document.querySelectorAll('.jogador').forEach(j => {
        j.querySelector('.img-silhueta').style.display = 'block';
        j.querySelector('.img-jogador').style.display = 'none';
        j.classList.remove('jogador-descoberto');
    });
};

const tentar = async () => {
    const nome = input.value.trim();
    if (!nome) return exibirMsg('Digite o nome de um jogador!', 'erro');
    desabilitar(true);
    try {
        const r = await fetch(CONTROLLER_URL, {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ nome })
        });
        if (!r.ok) throw new Error();
        processar(await r.json());
    } catch {
        exibirMsg('❌ Erro de conexão. Tente novamente!', 'erro');
    } finally {
        desabilitar(false); input.value = ''; input.focus();
    }
};

const processar = r => {
    if (!r.sucesso) return exibirMsg('❌ ' + r.mensagem, 'erro');
    if (r.acertou) {
        revelar(r.posicao, r.nome, r.foto);
        jogadoresDescobertos.add(r.posicao);
        atualizarContador();
        if (jogadoresDescobertos.size === totalJogadores) setTimeout(vitoria, 1e3);
        exibirMsg(r.mensagem, 'sucesso');
    } else exibirMsg(r.mensagem, 'erro');
};

const revelar = (pos, nome, foto) => {
    const j = document.querySelector(`[data-posicao="${pos}"]`);
    if (!j) return;
    const [sil, img] = [j.querySelector('.img-silhueta'), j.querySelector('.img-jogador')];
    img.src = foto; img.alt = nome; j.classList.add('jogador-descoberto');
    setTimeout(() => { sil.style.display = 'none'; img.style.display = 'block'; }, 300);
};

const exibirMsg = (t, tipo) => {
    msg.textContent = t;
    msg.className = tipo === 'sucesso' ? 'mensagem-sucesso' : 'mensagem-erro';
    setTimeout(() => msg.textContent === t && limparMsg(), 3e3);
};
const limparMsg = () => (msg.textContent = msg.className = '');
const atualizarContador = () => {
    contador.textContent = jogadoresDescobertos.size;
    contador.style.transform = 'scale(1.2)';
    setTimeout(() => contador.style.transform = 'scale(1)', 200);
};
const desabilitar = d => {
    input.disabled = d;
    const btn = form.querySelector('button');
    btn.disabled = d; btn.textContent = d ? 'Verificando...' : 'Tentar';
};
const vitoria = () => {
    modal.style.display = 'flex';
    document.body.style.animation = 'celebration 2s ease-in-out';
    setTimeout(() => document.body.style.animation = '', 2e3);
};
const esconderModal = () => modal.style.display = 'none';


document.head.insertAdjacentHTML('beforeend', `
<style>
@keyframes celebration {
  0%,100%{transform:scale(1);}
  25%{transform:scale(1.02) rotate(1deg);}
  75%{transform:scale(1.02) rotate(-1deg);}
}
</style>`);
