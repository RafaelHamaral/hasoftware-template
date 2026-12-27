<?php

/**
 * Conteúdo da página inicial (hero, sobre, serviços, contato, agendar).
 * Espera: $experienceLabel, $whatsAppUrl (e opcionalmente $title já definido para o header).
 */
require_once BASE_PATH . '/app/helpers/safe_html.php';
require BASE_PATH . '/app/views/partials/header.php';
require BASE_PATH . '/app/views/partials/config-flash.php';
?>

<section class="hero" id="inicio">
    <div class="hero__overlay"></div>
    <div class="hero__bg"></div>
    <div class="container hero__content">
        <h1 class="hero__title">
            <span class="hero__heading">
                <img
                    src="<?= BASE_URL ?><?= !empty($data['inicio']['imagem'])
                        ? 'uploads/' . htmlspecialchars($data['inicio']['imagem'], ENT_QUOTES, 'UTF-8')
                        : 'assets/images/brand/logo-ha-icon.png' ?>"
                    alt=""
                    width="160"
                    height="56"
                    class="hero__logo"
                    decoding="async"
                    fetchpriority="high"
                >
                <span class="hero__heading-text"><?= htmlspecialchars(
                    !empty($data['inicio']['titulo'])
                        ? $data['inicio']['titulo']
                        : 'Consultoria & Desenvolvimento de Software',
                    ENT_QUOTES,
                    'UTF-8'
                ) ?></span>
            </span>
        </h1>
        <p class="hero__tagline"><?= htmlspecialchars(($data['inicio']['subtitulo'] ?? '') ?: 'Transformando ideias em resultados. Soluções que fazem a diferença para o seu negócio.', ENT_QUOTES, 'UTF-8') ?></p>
        <div class="hero__actions">
            <a href="#contato" class="btn btn--primary hero__cta"><?= htmlspecialchars(($data['inicio']['botao_inicio'] ?? '') ?: 'Pedir orçamento', ENT_QUOTES, 'UTF-8') ?></a>
            <a href="<?= BASE_URL ?>projetos" class="btn btn--ghost hero__cta">Ver projetos</a>
        </div>
        <ul class="hero__benefits">
            <li>Software sob medida para o seu processo</li>
            <li>Atendimento direto com quem desenvolve</li>
            <li>Suporte contínuo após a entrega</li>
        </ul>
    </div>
</section>

<section class="about section" id="sobre">
    <div class="container about__container">
        <div class="about__text">
            <h2 class="section__title"><?= htmlspecialchars($data['sobre']['titulo'] ?? '', ENT_QUOTES, 'UTF-8') ?></h2>
            <?php if (trim((string) ($data['sobre']['subtitulo'] ?? '')) !== ''): ?>
                <p class="about__lead"><?= htmlspecialchars($data['sobre']['subtitulo'], ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <div class="about__body"><?= html_sanitize_fragment((string) ($data['sobre']['descricao'] ?? '')) ?></div>
        </div>
        <aside class="about__aside" aria-label="Experiência, especialidades e diferenciais">
            <div class="about__fact">
                <p class="about__fact-label">Experiência</p>
                <p class="about__fact-value"><?= htmlspecialchars($experienceLabel ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                <p class="about__fact-hint">Consultoria e desenvolvimento de software desde 2024.</p>
            </div>
            <div class="about__fact">
                <p class="about__fact-label">Especialidades</p>
                <ul class="about__list">
                    <li>Sites institucionais</li>
                    <li>E-commerce</li>
                    <li>Sistemas personalizados</li>
                    <li>Automação de rotinas</li>
                    <li>Dashboards</li>
                    <li>Suporte após a entrega</li>
                </ul>
            </div>
            <div class="about__fact">
                <p class="about__fact-label">Diferenciais</p>
                <ul class="about__list">
                    <li>Atendimento direto com quem desenvolve</li>
                    <li>Solução alinhada ao processo da empresa</li>
                    <li>Texto e conteúdo editáveis no painel</li>
                </ul>
            </div>
        </aside>
    </div>
</section>

<section class="services section section--alt" id="servicos">
    <div class="container">
        <h2 class="section__title section__title--center">Nossos serviços</h2>
        <p class="section__subtitle">Desenvolvimento e consultoria sob medida — do site ao sistema que a operação precisa.</p>
        <div class="services__grid">
            <article class="service-card">
                <div class="service-card__icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="14" rx="2" />
                        <path d="M8 21h8" />
                        <path d="M12 18v3" />
                    </svg>
                </div>
                <h3 class="service-card__title">Sites</h3>
                <p class="service-card__desc">Presença institucional clara, com conteúdo gerenciável e formulário de contato integrado ao atendimento.</p>
            </article>
            <article class="service-card">
                <div class="service-card__icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 7h15l-1.5 9h-12z" />
                        <path d="M6 7 5 3H2" />
                        <circle cx="9" cy="20" r="1.25" />
                        <circle cx="18" cy="20" r="1.25" />
                    </svg>
                </div>
                <h3 class="service-card__title">E-commerce</h3>
                <p class="service-card__desc">Loja alinhada ao seu processo de venda, catálogo e checkout — sem forçar um pacote genérico.</p>
            </article>
            <article class="service-card">
                <div class="service-card__icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="7" rx="1" />
                        <rect x="14" y="3" width="7" height="7" rx="1" />
                        <rect x="3" y="14" width="7" height="7" rx="1" />
                        <path d="M17 14v7" />
                        <path d="M14 17h7" />
                    </svg>
                </div>
                <h3 class="service-card__title">Sistemas personalizados</h3>
                <p class="service-card__desc">Aplicações internas e fluxos próprios da empresa, no lugar de planilhas e ferramentas desconectadas.</p>
            </article>
            <article class="service-card">
                <div class="service-card__icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 12a8 8 0 0 1 14.5-4.5" />
                        <path d="M20 4v4h-4" />
                        <path d="M20 12a8 8 0 0 1-14.5 4.5" />
                        <path d="M4 20v-4h4" />
                    </svg>
                </div>
                <h3 class="service-card__title"><a href="#consultoria">Automação</a></h3>
                <p class="service-card__desc">Reduza retrabalho em tarefas repetitivas. Use a calculadora abaixo para estimar o tempo que isso consome hoje.</p>
            </article>
            <article class="service-card">
                <div class="service-card__icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19V9" />
                        <path d="M10 19V5" />
                        <path d="M16 19v-7" />
                        <path d="M22 19V8" />
                    </svg>
                </div>
                <h3 class="service-card__title">Dashboards</h3>
                <p class="service-card__desc">Painéis para acompanhar indicadores da operação — vendas, atendimento ou o fluxo que você já controla.</p>
            </article>
            <article class="service-card">
                <div class="service-card__icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 8v4" />
                        <path d="M12 16h.01" />
                    </svg>
                </div>
                <h3 class="service-card__title">Suporte</h3>
                <p class="service-card__desc">Ajustes, evolução e acompanhamento depois da entrega, com canal direto de atendimento.</p>
            </article>
        </div>
        <div class="cta-row">
            <a href="#contato" class="btn btn--primary">Pedir orçamento</a>
        </div>

        <div class="task-calc" id="consultoria">
            <h3 class="task-calc__title">Quanto tempo essa tarefa consome?</h3>
            <p class="task-calc__lead">
                Estime horas, custo e economia potencial por mês e por ano. Informe o valor da hora só se quiser o impacto em reais. É uma estimativa, não uma proposta.
            </p>
            <form class="task-calc__form" id="taskCalcForm" action="#consultoria" method="get">
                <div class="task-calc__fields">
                    <div class="task-calc__field">
                        <label class="task-calc__label" for="taskCalcTimes">Vezes por semana</label>
                        <input
                            class="contact__form-input task-calc__input"
                            type="number"
                            id="taskCalcTimes"
                            name="vezes"
                            min="0"
                            step="any"
                            inputmode="decimal"
                            placeholder="Ex.: 12"
                        >
                    </div>
                    <div class="task-calc__field">
                        <label class="task-calc__label" for="taskCalcMinutes">Minutos por execução</label>
                        <input
                            class="contact__form-input task-calc__input"
                            type="number"
                            id="taskCalcMinutes"
                            name="minutos"
                            min="0"
                            step="any"
                            inputmode="decimal"
                            placeholder="Ex.: 15"
                        >
                    </div>
                    <div class="task-calc__field">
                        <label class="task-calc__label" for="taskCalcRate">Custo por hora (R$)</label>
                        <input
                            class="contact__form-input task-calc__input"
                            type="number"
                            id="taskCalcRate"
                            name="custo"
                            min="0"
                            step="any"
                            inputmode="decimal"
                            placeholder="Opcional"
                        >
                    </div>
                </div>
                <button type="submit" class="btn btn--primary" id="taskCalcSubmit">Calcular</button>
            </form>
            <p class="task-calc__error" id="taskCalcError" role="alert" hidden></p>
            <div class="task-calc__result" id="taskCalcResult" role="status" hidden>
                <ul class="task-calc__metrics">
                    <li>
                        <span class="task-calc__metric-label">Tempo</span>
                        <span class="task-calc__metric-value" id="taskCalcTime"></span>
                    </li>
                    <li id="taskCalcCostRow" hidden>
                        <span class="task-calc__metric-label">Custo estimado</span>
                        <span class="task-calc__metric-value" id="taskCalcCost"></span>
                    </li>
                    <li id="taskCalcSaveRow" hidden>
                        <span class="task-calc__metric-label">Economia potencial</span>
                        <span class="task-calc__metric-value" id="taskCalcSave"></span>
                    </li>
                </ul>
                <p class="task-calc__note">Base: 52 semanas e 12 meses. Economia potencial = tempo × custo/hora, se a tarefa deixar de ser feita manualmente.</p>
            </div>
            <div class="cta-row">
                <?php
                $taskCalcWhatsApp = !empty($whatsAppNumber);
                $taskCalcCtaHref = $taskCalcWhatsApp
                    ? 'https://wa.me/' . $whatsAppNumber . '?text=' . rawurlencode('Olá, quero automatizar uma tarefa repetitiva do meu negócio.')
                    : '#contato';
                ?>
                <a
                    class="btn btn--primary"
                    id="taskCalcCta"
                    href="<?= htmlspecialchars($taskCalcCtaHref, ENT_QUOTES, 'UTF-8') ?>"
                    <?php if ($taskCalcWhatsApp): ?>
                        target="_blank"
                        rel="noopener noreferrer"
                    <?php endif; ?>
                    data-whatsapp-number="<?= htmlspecialchars((string) $whatsAppNumber, ENT_QUOTES, 'UTF-8') ?>"
                    data-generic-message="Olá, quero automatizar uma tarefa repetitiva do meu negócio."
                >Quero automatizar essa tarefa</a>
            </div>
        </div>
    </div>
</section>

<section class="method section" id="metodologia">
    <div class="container">
        <h2 class="section__title section__title--center">Como trabalhamos</h2>
        <p class="section__subtitle">Cinco etapas claras, do entendimento do problema à entrada em produção.</p>
        <ol class="method__steps">
            <li class="method__step">
                <h3 class="method__name">Diagnóstico</h3>
                <p class="method__desc">Levantamos o contexto, as rotinas atuais e o que precisa ser resolvido, sem pressupor uma ferramenta pronta.</p>
            </li>
            <li class="method__step">
                <h3 class="method__name">Planejamento</h3>
                <p class="method__desc">Definimos escopo, prioridades e o caminho de entrega alinhado ao seu processo.</p>
            </li>
            <li class="method__step">
                <h3 class="method__name">Desenvolvimento</h3>
                <p class="method__desc">Construímos a solução sob medida, com acompanhamento direto durante o trabalho.</p>
            </li>
            <li class="method__step">
                <h3 class="method__name">Validação</h3>
                <p class="method__desc">Revisamos juntos o que foi feito, ajustamos o que faltar e confirmamos que atende ao combinado.</p>
            </li>
            <li class="method__step">
                <h3 class="method__name">Implantação</h3>
                <p class="method__desc">Colocamos em uso no ambiente real e combinamos o suporte após a entrega.</p>
            </li>
        </ol>
    </div>
</section>

<section class="faq section section--alt" id="faq">
    <div class="container">
        <h2 class="section__title section__title--center">Perguntas frequentes</h2>
        <p class="section__subtitle">Respostas objetivas sobre o trabalho. Sem cases inventados.</p>
        <div class="faq__list">
            <details class="faq__item">
                <summary>Como começa um projeto?</summary>
                <p>Pelo diagnóstico: entendemos o processo atual e o que precisa ser resolvido. Depois vêm planejamento, desenvolvimento, validação e implantação.</p>
            </details>
            <details class="faq__item">
                <summary>Vocês vendem um sistema pronto?</summary>
                <p>Não. Sites, lojas, sistemas, automações e painéis são alinhados ao fluxo da empresa, não a um pacote genérico.</p>
            </details>
            <details class="faq__item">
                <summary>Como peço orçamento?</summary>
                <p>Use o formulário de contato com empresa, WhatsApp e o serviço desejado. O orçamento previsto é opcional. Também dá para falar pelo WhatsApp, se o número estiver cadastrado.</p>
            </details>
            <details class="faq__item">
                <summary>O painel em Projetos é de um cliente?</summary>
                <p>Não. É uma demonstração com dados fictícios, para mostrar o tipo de indicador que um painel pode exibir.</p>
            </details>
            <details class="faq__item">
                <summary>Como os dados do site são tratados?</summary>
                <p>O formulário fica na área restrita para atendimento. Cookies são só os essenciais. Veja a <a href="<?= BASE_URL ?>privacidade">política de privacidade</a>.</p>
            </details>
        </div>
    </div>
</section>

<section class="contact section" id="contato">
    <div class="container contact__container">
        <div class="contact__info">
            <h2 class="section__title"><?= htmlspecialchars($data['contato']['titulo'] ?? '', ENT_QUOTES, 'UTF-8') ?></h2>
            <p class="contact__lead"><?= htmlspecialchars($data['contato']['descricao'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
            <!-- <ul class="contact__list">
                        <li>
                            <span class="contact__label"><?= htmlspecialchars($data['contato']['email_label'] ?? 'E-mail', ENT_QUOTES, 'UTF-8') ?></span>
                            <a href="mailto:<?= htmlspecialchars($data['contato']['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($data['contato']['email'] ?? '', ENT_QUOTES, 'UTF-8') ?></a>
                        </li>
                        <li>
                            <span class="contact__label"><?= htmlspecialchars($data['contato']['whatsapp_label'] ?? 'WhatsApp', ENT_QUOTES, 'UTF-8') ?></span>
                            <a href="<?= htmlspecialchars($whatsAppUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener"><?= htmlspecialchars($data['contato']['whatsapp'] ?? '', ENT_QUOTES, 'UTF-8') ?></a>
                        </li>
                        <li>
                            <span class="contact__label"><?= htmlspecialchars($data['contato']['telefone_label'] ?? 'Telefone', ENT_QUOTES, 'UTF-8') ?></span>
                            <a href="tel:<?= htmlspecialchars($data['contato']['telefone'] ?? '', ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($data['contato']['telefone'] ?? '', ENT_QUOTES, 'UTF-8') ?></a>
                        </li>
                    </ul> -->
            <form class="contact__form" id="contactForm" action="<?= BASE_URL ?>contato/enviar" method="post">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken ?? '', ENT_QUOTES, 'UTF-8') ?>">
                <label for="name" class="contact__form-label">Nome</label>
                <input type="text" id="name" name="name" class="contact__form-input" required maxlength="180" autocomplete="name" placeholder="Seu nome" value="<?= htmlspecialchars((string) ($contactDraft['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                <label for="email" class="contact__form-label">E-mail</label>
                <input type="email" id="email" name="email" class="contact__form-input" required maxlength="180" autocomplete="email" placeholder="seu@email.com" value="<?= htmlspecialchars((string) ($contactDraft['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                <label for="empresa" class="contact__form-label">Empresa</label>
                <input type="text" id="empresa" name="empresa" class="contact__form-input" required maxlength="180" autocomplete="organization" placeholder="Nome da empresa" value="<?= htmlspecialchars((string) ($contactDraft['empresa'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                <label for="whatsapp" class="contact__form-label">WhatsApp</label>
                <input type="tel" id="whatsapp" name="whatsapp" class="contact__form-input" required maxlength="20" inputmode="tel" autocomplete="tel" placeholder="DDD + número" value="<?= htmlspecialchars((string) ($contactDraft['whatsapp'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                <label for="servico" class="contact__form-label">Serviço desejado</label>
                <select id="servico" name="servico" class="contact__form-input" required>
                    <option value="">Selecione</option>
                    <?php foreach (($servicoOpcoes ?? []) as $servicoValue => $servicoLabel): ?>
                        <option value="<?= htmlspecialchars($servicoValue, ENT_QUOTES, 'UTF-8') ?>"<?= ($contactServico ?? '') === $servicoValue ? ' selected' : '' ?>>
                            <?= htmlspecialchars($servicoLabel, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <label for="orcamento" class="contact__form-label">Orçamento previsto (opcional)</label>
                <select id="orcamento" name="orcamento" class="contact__form-input">
                    <option value="">Não informar</option>
                    <?php
                    $orcamentoAtual = (string) ($contactDraft['orcamento'] ?? '');
                    foreach (($orcamentoOpcoes ?? []) as $orcamentoValue => $orcamentoLabel):
                    ?>
                        <option value="<?= htmlspecialchars($orcamentoValue, ENT_QUOTES, 'UTF-8') ?>"<?= $orcamentoAtual === $orcamentoValue ? ' selected' : '' ?>>
                            <?= htmlspecialchars($orcamentoLabel, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <label for="message" class="contact__form-label">Mensagem</label>
                <textarea
                    id="message"
                    name="message"
                    class="contact__form-input contact__form-textarea"
                    rows="4"
                    required
                    maxlength="5000"
                    placeholder="Como podemos ajudar?"
                    data-draft-key="hasoftware_contato_message"
                    data-painel-message="<?= htmlspecialchars($painelCtaMessage ?? '', ENT_QUOTES, 'UTF-8') ?>"
                ><?= htmlspecialchars($contactMessage ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                <button type="submit" class="btn btn--primary contact__form-btn">Enviar mensagem</button>
            </form>
            <?php if (!empty($siteSocialLinks) && is_array($siteSocialLinks)): ?>
            <div class="contact__social">
                <?php foreach ($siteSocialLinks as $social): ?>
                    <a
                        class="contact__social-link"
                        href="<?= htmlspecialchars((string) ($social['url'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                    ><?= htmlspecialchars((string) ($social['label'] ?? ''), ENT_QUOTES, 'UTF-8') ?></a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section section--minimal" id="agendar" aria-label="Agendar consultoria">
    <div class="container">
        <p class="section__subtitle">Pronto para dar o próximo passo com o seu projeto?</p>
        <div class="cta-row">
            <a
                href="<?= htmlspecialchars($whatsAppUrl, ENT_QUOTES, 'UTF-8') ?>"
                class="btn btn--primary"
                <?php if (!empty($whatsAppNumber)): ?>
                    target="_blank"
                    rel="noopener noreferrer"
                <?php endif; ?>
            >
                Agendar consultoria pelo WhatsApp
            </a>
        </div>
    </div>
</section>

<?php require BASE_PATH . '/app/views/partials/footer.php'; ?>