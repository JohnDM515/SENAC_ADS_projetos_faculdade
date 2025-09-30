
        <section class="container">
            <div class="row">
            <?php
                    $imoveis = [ 
                        [
                            "nome" => "Praia de Jericoacoara, Jijoca de Jericoacoara – CE",
                            "tamanho_terreno" => "360 m²",
                            "banheiros" => 2,
                            "suites" => 1,
                            "descritivo" => "Praia, linda aconchegante cristalina, sucego, ambiente diferente.",
                            "imagem" => "https://www.viagenscinematograficas.com.br/wp-content/uploads/2022/12/Praias-do-Ceara-Lagoa-do-Paraiso.jpg"
                        ],
                        [
                            "nome" => "Praia de Morro Branco, Beberibe – CE",
                            "tamanho_terreno" => "120 m²",
                            "banheiros" => 3,
                            "suites" => 2,
                            "descritivo" => "Ao terminar seu passeio pelas falésias, será oferecido um passeio de buggy até a Praia das Fontes.",
                            "imagem" => "https://www.viagenscinematograficas.com.br/wp-content/uploads/2022/12/Canoa-Quebrada-Morro-Branco-Ceara-2.jpg.webp"
                        ],
                        [
                            "nome" => "Praia Cabedelo-PB",
                            "tamanho_terreno" => "1.200 m²",
                            "banheiros" => 4,
                            "suites" => 3,
                            "descritivo" => "Praia Cabedelo, seus pontos turisticos, area Vermelha, por do sol, comidas.",
                            "imagem" => "https://www.ecoturismoecultura.com/img/cms/litoral%20norte/WP_20160822_11_24_52_Pro.jpg"
                        ],
                        [
                            "nome" => "Praia de Ponta Negra - RN",
                            "tamanho_terreno" => "250 m²",
                            "banheiros" => 3,
                            "suites" => 2,
                            "descritivo" => "A praia de Ponta Negra é famosa por suas águas mornas e cristalinas. A vista do Morro do Careca é um dos cartões-postais mais icônicos da região.",
                            "imagem" => "https://economyhoteis.com.br/wp-content/uploads/2023/06/natal-praia-ponta-negra-guarda-sois-1920x1080-1.jpg.webp"
                        ],
                        [
                            "nome" => "Praia dos Artistas - RN",
                            "tamanho_terreno" => "250 m²",
                            "banheiros" => 3,
                            "suites" => 2,
                            "descritivo" => "É um local de grande interesse turístico, com calçadão para caminhadas, restaurantes, quiosques e música ao vivo.",
                            "imagem" => "https://dynamic-media-cdn.tripadvisor.com/media/photo-o/22/ac/6a/36/caption.jpg?w=800&h=400&s=1"
                        ]
                    ];

                $total = count($imoveis);
                $col = 4;
                if($total > 3){
                   // $col = 2;
                }
                for ($i=0; $i < $total ; $i++) {                   
            ?>
                <div class="col-md-<?php echo $col; ?>">
                    <div class="card">
                        <img src="<?php echo $imoveis[$i]['imagem']; ?>" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $imoveis[$i]['nome']; ?></h5>
                            <p class="card-text"><?php echo substr($imoveis[$i]['descritivo'], 0, 80); ?></p>
                            <a href="#" class="btn btn-primary">Saiba mais</a>
                        </div>
                    </div>
                </div>  
            
            <?php
                 } // aqui finaliza nosso for
            ?>
            
        </section>
       