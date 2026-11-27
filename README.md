# Vértice Motors — site de concessionária em PHP

Projeto escolar: site profissional com **header**, **footer** e **componentes PHP reutilizáveis**.
Marca, carros, preços e telefones são fictícios.

## Como rodar
**XAMPP:** copie a pasta `vertice-motors` para `C:\xampp\htdocs\`, inicie o Apache e abra
`http://localhost/vertice-motors/`.
**Terminal (PHP 8+):** `php -S localhost:8000` dentro da pasta e abra `http://localhost:8000`.
Requer PHP 8.0 ou superior. Funciona sem internet (fontes e imagens estão no projeto).

## Páginas
`index.php` (início com vitrine rotativa) · `estoque.php` (filtros, ordenação, paginação) ·
`carro.php` (galeria, ficha, simulador, SEO) · `comparar.php` (até 3 carros) ·
`financiamento.php` · `vender.php` (avaliação do seu carro) · `sobre.php` · `contato.php` ·
`politica.php` (LGPD) · `404.php` · `sitemap.php`

## Componentes (pasta `componentes/`)
Cada um é uma função PHP com parâmetros, com imagem + texto + link + outro objeto:
- `header.php` e `footer.php` — cabeçalho e rodapé de todas as páginas
- `card-carro.php` — imagem, título/texto, link, preço, selo, placa, favoritar e comparar
- `card-servico.php` — imagem, texto, link, lista de benefícios e etiqueta
- `card-depoimento.php` — foto, texto, link e estrelas
- `card-equipe.php` — foto, cargo, link de WhatsApp e especialidades
- `hero-slider.php` — vitrine rotativa (imagem, texto, link, preço, selo, placa)
- `campo.php` (campo de formulário), `faq.php` (acordeão), `paginacao.php`

Exemplo:
```php
card_carro([
    'id' => 1, 'imagem' => 'aurora-gt.svg', 'titulo' => 'Aurora GT',
    'texto' => '2025 · 0 km', 'link' => 'carro.php?id=1',
    'preco' => 'R$ 389.900', 'selo' => 'Zero km',
]);
```

## Outras pastas
- `includes/config.php` — constantes e funções (`e()`, `moeda()`, `galeria()`...) · `includes/forms.php` — CSRF e registro
- `dados/carros.php` — estoque (copie um bloco para cadastrar um carro) · mensagens enviadas ficam em `dados/*.log`
- `assets/` — CSS, JavaScript, fontes e imagens SVG · `tools/gerar_imagens.py` — gera as ilustrações (`python3 tools/gerar_imagens.py assets/img`)

## Para usar fotos reais
Coloque as fotos em `assets/img/` e troque o nome do arquivo em `dados/carros.php`.

## Fotos reais (Volkswagen)

O estoque usa modelos Volkswagen reais. As fotos vêm do **Wikimedia Commons** (licenças livres, com crédito do autor em cada anúncio) e são carregadas pela internet via `commons_url()` em `includes/config.php`. Sem internet, aparece `assets/img/carro-padrao.svg`.
Para trocar ou cadastrar uma foto, edite `fotos` em `dados/carros.php` com o nome exato do arquivo no Commons. Preços, km e placas são fictícios; Volkswagen é marca de seu proprietário e o site não é uma concessionária oficial.

### Se as fotos não aparecerem

Rode uma vez, com internet, no terminal dentro da pasta do projeto: `php baixar_fotos.php`.
Ele salva as fotos em `assets/img/fotos/` e o site passa a usá-las direto, sem depender do Wikimedia Commons.
