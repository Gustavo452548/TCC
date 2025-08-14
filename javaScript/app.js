console.log("App JavaScript Funcionando");

// Constantes
const main = document.querySelector('main');
const footer = document.querySelector('footer');

const btnConfig = document.getElementById('btnConfig');
const configMenu = document.getElementById('configuracoes');

const btnCadastros = document.getElementById('btnCadastrar');
const cadastrosMenu = document.getElementById('cadastros'); console.log('fr4t54gyyun' + btnCadastros);

const btnPesq = document.getElementById('btnPesquisarM');
const pesqMenu = document.getElementById('pesquisar');

const menu = document.getElementById('menu');


// ------ CONFIGURAÇÔES ------ //
btnConfig.addEventListener('click', () => {
    // Alterna a classe 'open' no menu de configurações
    configMenu.classList.toggle('open');
    document.body.classList.toggle('fixo');
    main.classList.toggle('desfoque');
    footer.classList.toggle('desfoque');

    if (cadastrosMenu.classList.contains('open')) {
        cadastrosMenu.classList.toggle('open');
        menu.classList.toggle('open');
        cadastrosMenu.classList.toggle('close');
    }
    if (pesqMenu.classList.contains('open')) {
        pesqMenu.classList.toggle('open');
        pesqMenu.classList.toggle('close');
        menu.classList.toggle('open');
    }
    // 
});

if (btnCadastros) {
    btnCadastros.addEventListener('click', () => {
        // Alterna visibilidade
        console.log("a");
        cadastrosMenu.classList.toggle('open');
        menu.classList.toggle('open');
        cadastrosMenu.classList.toggle('close');

        // Fecha o menu de pesquisa se estiver aberto
        if (pesqMenu.classList.contains('open')) {
            pesqMenu.classList.remove('open');
            pesqMenu.classList.toggle('close');
            menu.classList.toggle('open');
        }
    });
}

btnPesq.addEventListener('click', () => {

    // Alterna visibilidade
    pesqMenu.classList.toggle('open');
    pesqMenu.classList.toggle('close');
    menu.classList.toggle('open');

    // Fecha o menu de cadastros se estiver aberto
    if (cadastrosMenu.classList.contains('open')) {
        cadastrosMenu.classList.remove('open');
        cadastrosMenu.classList.toggle('close');
        menu.classList.toggle('open');
    }
});

// --- Pesquisa Avançada --- //
const btnPesqA = document.querySelector('.btnPesqA');
const pesqA = document.querySelector('.pesqAvancada');

// Ao clicar no botão de abrir/fechar
if (btnPesqA) {
    btnPesqA.addEventListener('click', () => {
        if (pesqA) {
            pesqA.classList.toggle('open');

            // Salva o estado no localStorage
            if (pesqA.classList.contains('open')) {
                localStorage.setItem('pesqAvancadaAberta', 'true');
            } else {
                localStorage.removeItem('pesqAvancadaAberta');
            }
        }
    });
}

// Ao carregar a página, verifica se deve manter aberta
if (pesqA && localStorage.getItem('pesqAvancadaAberta') === 'true') {
    pesqA.classList.add('open');
}
// ----- MUDANDO O TEMA, CLARO E ESCURO ----- //
const btnAlternar = document.getElementById('alternar');

// Função para obter o valor de um cookie pelo nome
function getCookie(name) {
    const cookies = document.cookie.split(';');
    for (let i = 0; i < cookies.length; i++) {
        const cookie = cookies[i].trim();
        if (cookie.startsWith(`${name}=`)) {
            return cookie.substring(name.length + 1);
        }
    }
    return null;
}

// Aplica o tema salvo no cookie ao carregar a página
document.addEventListener('DOMContentLoaded', () => {
    const savedTheme = getCookie('theme') || 'modoClaro'; // Padrão é claro
    document.body.classList.remove('modoClaro', 'modoEscuro');
    document.body.classList.add(savedTheme);

    // Atualiza o estado do checkbox com base no tema
    btnAlternar.checked = savedTheme === 'modoEscuro';
});

// Alterna entre modo claro e escuro ao clicar no slider
btnAlternar.addEventListener('change', () => {
    if (btnAlternar.checked) {
        document.body.classList.remove('modoClaro');
        document.body.classList.add('modoEscuro');
    } else {
        document.body.classList.remove('modoEscuro');
        document.body.classList.add('modoClaro');
    }

    // Define o cookie com o valor do tema atual
    const currentTheme = btnAlternar.checked ? 'modoEscuro' : 'modoClaro';
    document.cookie = `theme=${currentTheme}; path=/; SameSite=Lax`;
    console.log(`Tema salvo: ${currentTheme}`); // Debug
});

// -------- CADASTROS, AVANÇO PELAS ETAPAS DO CADASTRO ------ //
let contagem = 0;
const partes = document.querySelectorAll('.parte');

function parteCerta(idParte) {
    partes.forEach((parte, index) => {
        parte.classList.toggle('open', index === idParte);
    });
}

function proxParte() {
    console.log("proximo");
    if (contagem < partes.length - 1) {
        contagem++;
        parteCerta(contagem);
        voltaTopo();
    }
}

function voltarParte() {
    if (contagem > 0) {
        contagem--;
        parteCerta(contagem);
        voltaTopo();
    }
}

function voltaTopo() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth' // Adiciona uma animação suave
    });
}

parteCerta(contagem);


// --- AUTO COMPLETAR O ENDEREÇO PELO CEP --- //
document.addEventListener('DOMContentLoaded', function () {
    const cepInput = document.getElementById('cep');

    if (!cepInput) return; // segurança

    cepInput.addEventListener('blur', function () {
        const cep = this.value.replace(/\D/g, '');

        if (cep.length !== 8) {
            alert('CEP inválido. O CEP deve ter 8 dígitos.');
            return;
        }

        fetch(`https://viacep.com.br/ws/${cep}/json/`)
            .then(response => response.json())
            .then(data => {
                if (data.erro) {
                    alert('CEP não encontrado.');
                    return;
                }

                document.getElementById('rua').value = data.logradouro;
                document.getElementById('bairro').value = data.bairro;
                document.getElementById('cidade').value = data.localidade;
                document.getElementById('estado').value = data.uf;
            })
            .catch(error => {
                console.error('Erro ao buscar o CEP:', error);
                alert('Erro ao buscar o CEP. Tente novamente.');
            });
    });
});

// ----------- MENSAGEM ------------- //

document.addEventListener("DOMContentLoaded", () => {
    const msg = document.getElementById("msg");

    if (msg) {
        setTimeout(() => {
            msg.classList.add("fadeOut");
        }, 3000);

        setTimeout(() => {
            msg.style.display = "none";
        }, 3500);
    };
});

let pagina = "";
let formAcao = "";
const msng = document.getElementById('msng');

function confirmTrail(url, action, nome, event) {
    event.preventDefault();
    switch (action) {
        case "sair":
            msng.textContent = "Tem certeza de que deseja sair de sua conta " + nome + "?";
            break;
        case "sairAdm":
            msng.textContent = "Tem certeza de que deseja sair de sua conta de Administrador " + nome + "?";
            break;
        case "excluir":
            msng.textContent = "Tem certeza de que deseja excluir o registro " + nome + " do banco de dados?";
            break;
        case "restaurar":
            msng.textContent = "Tem certeza de que deseja Restaurar o registro de " + nome + " no banco de dados?";
            break;
        // case "registrarCaso":
        //     msng.textContent = "Tem certeza de que deseja excluir o registro " + nome + " do banco de dados?";
        //     break;
    }
    console.log("indo");
    document.getElementById("confirmBox").classList.remove("hidden");
    pagina = url;
    formAcao = "";
    return false;
}

// Para aprovar ou rejeitar Adm
function confirmTrailAction(acao) {
    msng.textContent = `Tem certeza que deseja "${acao}" como Administrador no sistema?`;
    document.getElementById("confirmBox").classList.remove("hidden");
    formAcao = acao;
    return false;  // previne submit automático
}

function confirmYes() {
    if (formAcao) {
        const form = document.getElementById('formAdm');
        document.getElementById('acaoInput').value = formAcao;
        form.submit();
    } else {
        document.getElementById("confirmBox").classList.add("hidden");
        window.location.href = pagina;
    }
}

function confirmNo() {
    document.getElementById("confirmBox").classList.add("hidden");
    formAcao = "";
    return false;
}

// ------------ Verifica Email -------------- //


// ------------ Imagem Cadastro ------------- //
const preview = document.getElementById('previewImagem');

if (preview) {
    document.getElementById('foto').addEventListener('change', function (event) {
        const file = event.target.files[0];

        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
            };
            reader.readAsDataURL(file);
        } else {
            preview.src = '/trail/imagens/pessoas/placeholder.jpg';
        }
    });
}

// -------- Alterar tamanho letra ------- //
let tamanhoFonte = parseInt(localStorage.getItem('tamanhoFonte')) || 16;

function alterarTamanhoFonte(operacao) {
    console.log("indo")
    if (operacao === '+') {
        tamanhoFonte += 2;
    } else if (operacao === '-') {
        tamanhoFonte -= 2;
    }

    // Limite mínimo e máximo
    if (tamanhoFonte < 12) tamanhoFonte = 12;
    if (tamanhoFonte > 22) tamanhoFonte = 22;


    // Aplica
    document.documentElement.style.fontSize = tamanhoFonte + 'px';
    localStorage.setItem('tamanhoFonte', tamanhoFonte);

    // Atualiza display
    nomeTamanho();
}

// Ao carregar, aplica e exibe
document.addEventListener('DOMContentLoaded', () => {
    document.documentElement.style.fontSize = tamanhoFonte + 'px';
    nomeTamanho();
});

function nomeTamanho() {
    switch (tamanhoFonte) {
        case 12:
            document.getElementById('displayTamanho').textContent = 'Muito Pequena';
            break;
        case 14:
            document.getElementById('displayTamanho').textContent = 'Pequena';
            break;
        case 16:
            document.getElementById('displayTamanho').textContent = 'Normal';
            break;
        case 18:
            document.getElementById('displayTamanho').textContent = 'Média';
            break;
        case 20:
            document.getElementById('displayTamanho').textContent = 'Grande';
            break;
        case 22:
            document.getElementById('displayTamanho').textContent = 'Enorme';
            break;
        default:
            document.getElementById('displayTamanho').textContent = tamanhoFonte + 'px';
            break;
    }
}


// -------- MÁSCARA COS CADASTROS --------- //

$('.cpf').mask('000.000.000-00', { reverse: false });
$('.tel').mask('(00) 00000-0000', { reverse: false });
$('.rg').mask('00.000.000-0', { reverse: false });
$('.cep').mask('00000-000', { reverse: false });

// --------- LIBRAS ----------- //

