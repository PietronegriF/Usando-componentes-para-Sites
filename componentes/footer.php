</main>

<footer class="rodape">
    <div class="container rodape__grade">
        <div>
            <a class="logo logo--claro" href="index.php">
                <svg viewBox="0 0 40 40" width="32" height="32" aria-hidden="true"><path d="M3 8h9l8 17 8-17h9L20 36z" fill="currentColor"/><path d="M20 36 12 8h4l4 12 4-12h4z" fill="#6c8bff"/></svg>
                <span>Vértice <b>Motors</b></span>
            </a>
            <p class="rodape__texto">Volkswagen novos, seminovos e elétricos com procedência, laudo cautelar e garantia por escrito desde 2009.</p>
        </div>
        <div>
            <h4>Navegue</h4>
            <ul>
                <li><a href="estoque.php">Estoque completo</a></li>
                <li><a href="financiamento.php">Financiamento</a></li>
                <li><a href="vender.php">Venda seu carro</a></li>
                <li><a href="comparar.php">Comparar carros</a></li>
                <li><a href="sobre.php">Sobre nós</a></li>
                <li><a href="contato.php">Contato</a></li>
            </ul>
        </div>
        <div>
            <h4>Categorias</h4>
            <ul>
                <?php foreach (categorias() as $cat => $qtd): ?>
                    <li><a href="estoque.php?categoria=<?= urlencode($cat) ?>"><?= e(ucfirst($cat)) ?> (<?= $qtd ?>)</a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div>
            <h4>Visite a loja</h4>
            <address>
                <?= e(SITE_ENDERECO) ?><br>
                <?= e(SITE_HORARIO) ?><br>
                <a href="tel:<?= e(SITE_TEL_LINK) ?>"><?= e(SITE_TELEFONE) ?></a><br>
                <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a>
            </address>
        </div>
    </div>
    <div class="container rodape__base">
        <span>© <?= date('Y') ?> <?= e(SITE_NOME) ?>. Projeto escolar: preços e quilometragem fictícios.</span>
        <p class="rodape__aviso">Volkswagen e os nomes dos modelos são marcas de seus proprietários. Este site não é uma concessionária oficial. Fotos do Wikimedia Commons, sob licenças livres, com crédito em cada anúncio e em <a href="sobre.php#creditos">Sobre nós</a>.</p>
        <span><a href="politica.php">Privacidade e cookies</a> · <a href="#conteudo">Voltar ao topo</a></span>
    </div>
</footer>

<div class="barra-comparar" data-barra-comparar hidden>
    <span><strong data-comparar-total>0</strong> carro(s) para comparar (máx. 3)</span>
    <span class="barra-comparar__acoes">
        <button type="button" class="botao botao--mini botao--fantasma-claro" data-comparar-limpar>Limpar</button>
        <a class="botao botao--mini botao--claro" href="comparar.php" data-comparar-link>Comparar agora</a>
    </span>
</div>

<div class="cookies" data-cookies hidden role="dialog" aria-label="Aviso de cookies">
    <p>Usamos armazenamento local apenas para guardar seus favoritos e preferências, sem rastrear você. Saiba mais na <a href="politica.php">política de privacidade</a>.</p>
    <button type="button" class="botao botao--mini" data-cookies-ok>Entendi</button>
</div>

<a class="whats" href="https://wa.me/<?= e(SITE_WHATS) ?>?text=<?= rawurlencode('Olá! Vim pelo site da ' . SITE_NOME . '.') ?>" target="_blank" rel="noopener" aria-label="Falar pelo WhatsApp">
    <svg viewBox="0 0 24 24" width="26" height="26" aria-hidden="true"><path fill="currentColor" d="M12 2a10 10 0 0 0-8.5 15.2L2 22l4.9-1.5A10 10 0 1 0 12 2zm5.2 14.1c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.300-.7-2.800-1.200-4.600-4-4.700-4.200-.1-.2-1.100-1.500-1.100-2.800s.7-2 1-2.300c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 1.900c.1.2.1.3 0 .5l-.4.6c-.1.1-.3.3-.1.6.2.3.8 1.300 1.700 2.100 1.100 1 2.100 1.300 2.400 1.400.3.1.4.1.6-.1l.8-1c.2-.3.4-.2.6-.1l1.800.9c.3.1.5.2.5.3.1.2.1.8-.1 1.300z"/></svg>
</a>

<script src="assets/js/main.js"></script>
</body>
</html>
