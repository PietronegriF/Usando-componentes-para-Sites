<?php
/**
 * "Banco de dados" do estoque: modelos reais da Volkswagen.
 * Preços, quilometragem e placas são FICTÍCIOS (projeto escolar).
 *
 * 'fotos' => lista de [nome do arquivo no Wikimedia Commons, autor].
 * A primeira foto é a principal. Para cadastrar um carro novo, copie um bloco,
 * troque o id e informe os arquivos de foto (em commons.wikimedia.org).
 */
return [
    [
        'id' => 1, 'nome' => 'Golf GTI', 'marca' => 'Volkswagen', 'categoria' => 'esportivo',
        'ano' => 2023, 'km' => 12000, 'preco' => 299900, 'cambio' => 'Automático DSG 7 marchas',
        'combustivel' => 'Gasolina', 'cor' => 'Cinza Dolphin', 'potencia' => '245 cv',
        'destaque' => true, 'selo' => 'Esportivo',
        'descricao' => 'O hatch esportivo mais famoso da Volkswagen: motor 2.0 TSI de 245 cv, câmbio DSG de dupla embreagem e acerto de suspensão feito para o dia a dia e para a estrada.',
        'itens' => ['Motor 2.0 TSI turbo', 'Câmbio DSG de 7 marchas', 'Bancos esportivos', 'Painel digital', 'Faróis em LED'],
        'fotos' => [
            ['VW Golf GTI (VIII) – h 03012021.jpg', '© M 93'],
        ],
    ],
    [
        'id' => 2, 'nome' => 'T-Cross Highline', 'marca' => 'Volkswagen', 'categoria' => 'suv',
        'ano' => 2023, 'km' => 28000, 'preco' => 129900, 'cambio' => 'Automático 6 marchas',
        'combustivel' => 'Flex', 'cor' => 'Branco Puro', 'potencia' => '128 cv',
        'destaque' => true, 'selo' => null,
        'descricao' => 'SUV compacto com motor 1.0 TSI turbo, boa altura do solo e porta-malas de 373 litros. Equilibra consumo, espaço e tecnologia para a família.',
        'itens' => ['Motor 1.0 TSI turbo flex', 'Central multimídia com espelhamento', 'Ar-condicionado digital', 'Controle de estabilidade', 'Revisões em dia'],
        'fotos' => [
            ['Volkswagen T-Cross (2023) 1X7A2499.jpg', 'Alexander-93'],
        ],
    ],
    [
        'id' => 3, 'nome' => 'ID.4', 'marca' => 'Volkswagen', 'categoria' => 'elétrico',
        'ano' => 2022, 'km' => 25000, 'preco' => 289900, 'cambio' => 'Automático (1 marcha)',
        'combustivel' => 'Elétrico', 'cor' => 'Preto Grenadilla', 'potencia' => '204 cv',
        'destaque' => true, 'selo' => 'Elétrico',
        'descricao' => 'SUV 100% elétrico da família ID.: silencioso, com torque instantâneo, atualizações de software online e custo por quilômetro muito menor que o de um carro a combustão. Veículo importado.',
        'itens' => ['100% elétrico', 'Cabo de recarga incluso', 'Painel digital ID. Cockpit', 'Piloto automático adaptativo', 'Bateria com laudo de saúde'],
        'fotos' => [
            ['Volkswagen ID.4 1X7A0360.jpg', 'Alexander Migl'],
            ['Volkswagen ID.4 E21 Grenadilla Black Metallic (1).jpg', 'Damian B Oh'],
            ['2020 Volkswagen ID.4 Pro (Netherlands) rear view.jpg', 'Dennis Elzinga'],
        ],
    ],
    [
        'id' => 4, 'nome' => 'Polo Highline', 'marca' => 'Volkswagen', 'categoria' => 'hatch',
        'ano' => 2021, 'km' => 41000, 'preco' => 84900, 'cambio' => 'Automático 6 marchas',
        'combustivel' => 'Flex', 'cor' => 'Prata Sirius', 'potencia' => '128 cv',
        'destaque' => false, 'selo' => 'Oferta',
        'descricao' => 'Hatch compacto com motor 1.0 TSI, ótimo para a cidade e para viajar. Acabamento acima da média da categoria e baixo custo de manutenção.',
        'itens' => ['Motor 1.0 TSI turbo flex', 'Painel digital', 'Sensor de estacionamento', 'Central multimídia', 'Laudo cautelar aprovado'],
        'fotos' => [
            ['Volkswagen Polo VI (2021) IMG 5700.jpg', 'Alexander Migl'],
            ['Volkswagen Polo VI (2021) IMG 5697.jpg', 'Alexander Migl'],
            ['Volkswagen Polo VI (2021) IMG 5732.jpg', 'Alexander Migl'],
        ],
    ],
    [
        'id' => 5, 'nome' => 'Amarok V6 Extreme', 'marca' => 'Volkswagen', 'categoria' => 'picape',
        'ano' => 2023, 'km' => 40000, 'preco' => 329900, 'cambio' => 'Automático 10 marchas',
        'combustivel' => 'Diesel', 'cor' => 'Cinza Indium', 'potencia' => '258 cv',
        'destaque' => true, 'selo' => 'V6',
        'descricao' => 'Picape grande com motor V6 diesel, tração 4x4 permanente e câmbio de 10 marchas. Capacidade de reboque de até 3,5 toneladas e conforto de SUV na cabine.',
        'itens' => ['Motor 3.0 V6 TDI', 'Tração 4Motion', 'Câmbio automático de 10 marchas', 'Capota marítima', 'Revisões na rede autorizada'],
        'fotos' => [
            ['Volkswagen Amarok Mk2 1X7A0808.jpg', 'Alexander-93'],
        ],
    ],
    [
        'id' => 6, 'nome' => 'Virtus Highline', 'marca' => 'Volkswagen', 'categoria' => 'sedan',
        'ano' => 2023, 'km' => 22000, 'preco' => 109900, 'cambio' => 'Automático 6 marchas',
        'combustivel' => 'Flex', 'cor' => 'Cinza Platinum', 'potencia' => '128 cv',
        'destaque' => false, 'selo' => null,
        'descricao' => 'Sedan compacto com um dos maiores porta-malas da categoria (521 litros) e motor 1.0 TSI. Confortável para a família e econômico na estrada.',
        'itens' => ['Porta-malas de 521 litros', 'Motor 1.0 TSI turbo flex', 'Central multimídia', 'Câmera de ré', 'Garantia Vértice de 6 meses'],
        'fotos' => [
            ['Volkswagen Virtus 1.6 MSi Trendline 2023.jpg', 'RL GNZLZ'],
            ['2023 Volkswagen Virtus Topline front 20230520.jpg', 'Dairokkan9'],
            ['2023 Volkswagen Virtus Topline rear 20230520.jpg', 'Dairokkan9'],
        ],
    ],
    [
        'id' => 7, 'nome' => 'Tiguan Allspace R-Line', 'marca' => 'Volkswagen', 'categoria' => 'suv',
        'ano' => 2022, 'km' => 31000, 'preco' => 249900, 'cambio' => 'Automático DSG 7 marchas',
        'combustivel' => 'Gasolina', 'cor' => 'Cinza Platinum', 'potencia' => '220 cv',
        'destaque' => true, 'selo' => '7 lugares',
        'descricao' => 'SUV médio com sete lugares, motor 2.0 TSI de 220 cv e tração integral 4Motion. Muito espaço para a família e acabamento premium.',
        'itens' => ['7 lugares', 'Tração integral 4Motion', 'Teto solar panorâmico', 'Painel digital', 'Assistente de estacionamento'],
        'fotos' => [
            ['Volkswagen Tiguan Allspace 2.0 TSI AD FL Platinum Gray Metallic (1).jpg', 'Damian B Oh'],
            ['2019 Volkswagen Tiguan Allspace R-Line TDi 4Motion 2.0.jpg', 'Vauxford'],
            ['2018 Volkswagen Tiguan Allspace SE NAV TD 2.0 Front.jpg', 'Vauxford'],
        ],
    ],
    [
        'id' => 8, 'nome' => 'Nivus Highline', 'marca' => 'Volkswagen', 'categoria' => 'suv',
        'ano' => 2021, 'km' => 35000, 'preco' => 112900, 'cambio' => 'Automático 6 marchas',
        'combustivel' => 'Flex', 'cor' => 'Cinza Platinum', 'potencia' => '128 cv',
        'destaque' => false, 'selo' => null,
        'descricao' => 'SUV cupê compacto com visual esportivo, motor 1.0 TSI e central multimídia sem fio. Teto caído e boa dirigibilidade.',
        'itens' => ['Visual SUV cupê', 'Motor 1.0 TSI turbo flex', 'Multimídia VW Play', 'Alerta de ponto cego', 'Laudo cautelar aprovado'],
        'fotos' => [
            ['Volkswagen Nivus 200 TSi Comfortline 2021.jpg', 'RL GNZLZ'],
            ['2021 Volkswagen Nivus 200 TSi Comfortline (Chile) rear view.jpg', 'RL GNZLZ'],
            ['Volkswagen Nivus Brazil front.jpg', 'Mateusmatsuda'],
        ],
    ],
    [
        'id' => 9, 'nome' => 'Taos Comfortline', 'marca' => 'Volkswagen', 'categoria' => 'suv',
        'ano' => 2023, 'km' => 19000, 'preco' => 179900, 'cambio' => 'Automático 6 marchas',
        'combustivel' => 'Flex', 'cor' => 'Cinza Platinum', 'potencia' => '150 cv',
        'destaque' => false, 'selo' => null,
        'descricao' => 'SUV de porte médio, com motor 1.4 TSI de 150 cv, bom espaço interno e porta-malas de 498 litros. Equilíbrio entre conforto e custo.',
        'itens' => ['Motor 1.4 TSI turbo', 'Porta-malas de 498 litros', 'Painel digital', 'Partida sem chave', 'Garantia de fábrica'],
        'fotos' => [
            ['Volkswagen Taos 1X7A6750.jpg', 'Alexander-93'],
            ['Volkswagen Taos 1X7A6748.jpg', 'Alexander-93'],
            ['2022 Volkswagen Taos SE, rear.jpg', 'Kevauto'],
        ],
    ],
    [
        'id' => 10, 'nome' => 'Saveiro Robust Cabine Dupla', 'marca' => 'Volkswagen', 'categoria' => 'picape',
        'ano' => 2023, 'km' => 15000, 'preco' => 89900, 'cambio' => 'Manual 5 marchas',
        'combustivel' => 'Flex', 'cor' => 'Preto Ninja', 'potencia' => '104 cv',
        'destaque' => false, 'selo' => null,
        'descricao' => 'A picape compacta mais tradicional do Brasil, na versão cabine dupla. Ótima para trabalhar e levar a família, com caçamba de 700 litros.',
        'itens' => ['Cabine dupla', 'Caçamba de 700 litros', 'Ar-condicionado', 'Direção elétrica', 'Revisões em dia'],
        'fotos' => [
            ['Volkswagen Saveiro Mk8 Double Cab base black in Maldonado - front.jpg', 'NaBUru38'],
        ],
    ],
    [
        'id' => 11, 'nome' => 'Jetta GLI', 'marca' => 'Volkswagen', 'categoria' => 'sedan',
        'ano' => 2013, 'km' => 78000, 'preco' => 79900, 'cambio' => 'Automático DSG 6 marchas',
        'combustivel' => 'Gasolina', 'cor' => 'Preto Profundo', 'potencia' => '211 cv',
        'destaque' => false, 'selo' => 'Oferta',
        'descricao' => 'Sedan esportivo com motor 2.0 TSI turbo e câmbio DSG. Bem conservado, histórico de manutenção completo e muita personalidade.',
        'itens' => ['Motor 2.0 TSI turbo', 'Câmbio DSG', 'Bancos de couro', 'Rodas de liga leve', 'Histórico de manutenção'],
        'fotos' => [
            ['2013 Volkswagen Jetta GLI Autobahn in Deep Black Metallic, Front Right, 12-25-2021.jpg', 'Elise240SX'],
            ['2012 Volkswagen Jetta GLI -- 2012 DC.JPG', 'IFCAR'],
        ],
    ],
    [
        'id' => 12, 'nome' => 'Gol 1.0', 'marca' => 'Volkswagen', 'categoria' => 'hatch',
        'ano' => 2019, 'km' => 52000, 'preco' => 49900, 'cambio' => 'Manual 5 marchas',
        'combustivel' => 'Flex', 'cor' => 'Branco Cristal', 'potencia' => '82 cv',
        'destaque' => false, 'selo' => 'Oferta',
        'descricao' => 'O hatch popular mais conhecido do país: simples, econômico e com peças baratas em qualquer cidade. Ideal para quem busca o primeiro carro.',
        'itens' => ['Motor 1.0 flex', 'Ar-condicionado', 'Direção elétrica', 'Vidros e travas elétricos', 'Laudo cautelar aprovado'],
        'fotos' => [
            ['VW Gol G7 24-06-2023.jpg', 'Ary8600'],
            ['Volkswagen Gol G8 in Montevideo.jpg', null],
        ],
    ],
];
