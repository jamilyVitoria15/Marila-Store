create database marila_store default character set utf8 collate utf8_general_ci;
-- drop database marila_store;
use marila_store;


create table usuarios(
usuario int(11) not null primary key auto_increment,
nome varchar(30) not null,
email varchar(30) not null,
senha varchar(255) not null,
cpf varchar(11) not null,
contato varchar(11) not null
) engine=InnoDB default charset=utf8;


create table endereco(
cod int(11) not null primary key auto_increment,
estado varchar(2) not null,
cidade varchar(30) not null,
cep varchar(9) not null,
logradouro varchar(25) not null,
bairro varchar(30) not null,
numero int not null
) engine=InnoDB default charset=utf8;

create table endereco_usuario(
id_usuario int not null,
id_endereco int not null,
foreign key (id_usuario) references usuarios (usuario),
foreign key (id_endereco) references endereco (cod)
) engine=InnoDB default charset=utf8;

create table produto(
cod int(11) not null primary key auto_increment,
nome varchar(50) not null,
categoria varchar(3) not null,
descricao varchar(500) null,
preco decimal(10,2) not null,
imagem varchar(100) not null
) engine=InnoDB default charset=utf8;

CREATE TABLE estoque_tamanho (
    cod INT(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
    quantidade INT(11) NOT NULL,
    tamanho VARCHAR(3) NULL,
    id_produto INT NOT NULL,
    FOREIGN KEY (id_produto) REFERENCES produto (cod)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;


create table item(
cod int(11) not null primary key auto_increment,
quantidade int(11) not null,
id_produto int not null,
FOREIGN KEY (id_produto) REFERENCES produto (cod)
) engine=InnoDB default charset=utf8;

create table venda(
cod int(11) not null primary key auto_increment,
tipo_pagamento varchar(8) not null,
data_venda date not null,
valor_final decimal(10,2) not null,
id_endereco int not null,
id_usuario int not null,
foreign key (id_usuario) references usuarios (usuario),
FOREIGN KEY (id_endereco) REFERENCES endereco (cod)
) engine=InnoDB default charset=utf8;

insert into usuarios(usuario, nome, senha) values
('admin', 'Admin', '$2y$10$czRuSmzdzcZ9aINEHwBaoeK53hqGapcht/tGIf39u/80MWR.VZS3q');



insert into produto(nome, categoria, descricao, preco, imagem) values
('Conjunto Short Saia + Suéter', 'r', 'Conjunto preto: Blusa ou moletom de mangas longas com acabamento liso, em tecido leve. A saia preta curta complementa o visual com um toque urbano e moderno. Este look oferece simplicidade e estilo, podendo ser usado tanto para saídas casuais quanto para ocasiões noturnas.', '169.90', 'IMG/roupa5.png'),
('Conjunto Short Saia + Blazer','r', 'Conjunto nude: Feito de tecido leve, com mangas longas e um corte ajustado ao corpo. A tonalidade bege neutra torna a peça elegante e versátil, ideal para ambientes semi-formais, como jantares ou reuniões casuais.','179.90','IMG/roupa6.png'),
('Calça jeans mom', 'r', 'Camiseta branca com calça jeans de corte reto: Um visual básico e atemporal. A calça jeans tem uma modelagem solta, enquanto a camiseta é simples e confortável. Ideal para o dia a dia.', '129.90', 'IMG/roupa12.png'),
('Cardigan + Short Alfaiataria','r','Cardigã preto com saia bege: O cardigã é de tecido leve, com corte aberto e mangas longas. A saia, em tom bege claro, possui cintura alta, sugerindo um visual casual-chique e fácil de combinar.','152.90','IMG/roupa11.png'),
('Vestido Floral', 'r', 'Vestido estampado tropical: Confeccionado em tecido leve, o vestido possui uma estampa de folhagens em tons de verde e laranja. A peça é fresca e casual, perfeita para dias ensolarados ou ambientes praianos.', '99.90', 'IMG/roupa13.png'),
('Conjunto Laura', 'r', 'Camiseta branca com shorts azul claro: A camiseta tem corte simples e reto, combinada com shorts leves e confortáveis. Um look descontraído para passeios informais ou atividades ao ar livre.','130.00', 'IMG/roupa14.png'),
('Conjunto Clara', 'r', 'Cropped preto com calça de alfaiataria cinza: O cropped é justo e sem alças, oferecendo um visual moderno. A calça cinza tem modelagem reta e solta, proporcionando um equilíbrio entre elegância e conforto.', '170.00','IMG/roupa15.png'),
('Vestido Longo', 'n', 'Vestido longo rosa: Feito com tecido leve e fluido, sem mangas e com alças finas. O vestido possui franzidos verticais e camadas em babados na saia, conferindo movimento e elegância casual. É uma peça ideal para dias quentes ou eventos diurnos descontraídos.', '179.90', 'IMG/roupa1.png'),
('Saia em Camurça + Body Manga Longa','r', 'Blusa bege com saia preta: A blusa tem mangas compridas e um leve brilho, sugerindo um tecido fino e sofisticado. A saia é curta, em corte reto e básico, criando um contraste elegante e moderno.','149.90','IMG/roupa9.png'),
('Vestido Manga Longa','n', 'Vestido curto de manga longa em verde oliva, com caimento reto e confortável. Possui mangas levemente bufantes que ajustam-se nos punhos, ideal para looks casuais e modernos. ','99.90','IMG/roupa7.png'),
('Vestido Longo', 'r', 'Vestido longo rosa: Feito com tecido leve e fluido, sem mangas e com alças finas. O vestido possui franzidos verticais e camadas em babados na saia, conferindo movimento e elegância casual. É uma peça ideal para dias quentes ou eventos diurnos descontraídos.','179.90', 'IMG/roupa1.png'),
('Vestido Manga Longa','r', 'Vestido curto de manga longa em verde oliva, com caimento reto e confortável. Possui mangas levemente bufantes que ajustam-se nos punhos, ideal para looks casuais e modernos. ', '99.90','IMG/roupa7.png');


insert into produto(nome, categoria, descricao, preco, imagem) values
('Natura Tododia Ameixa e Flor de Baunilha, 400ml', 'c', 'Como símbolo de sensualidade e intensidade, a Loção Hidratante Desodorante Corporal Nativa Spa Ameixa Negra é um estímulo para a pele. É a união de hidratação profunda com um delicioso aroma floral orienta amadeirado.', '68.90', 'IMG/cosmeticos1.png'),
('Natura Protetor Clareador FPS 70, 50ml', 'c','Protetor Solar Clareador Natura Chronos, um aliado indispensável para a saúde e beleza da sua pele. Além de oferecer proteção contra os raios UVB e UVA, este Protetor Solar Clareador também uniformiza o tom da pele,clareando e prevenindo áreas escurecidas.  Com o Protetor Solar Natura Chronos, você pode curtir o sol com confiança e cuidado.', '106.90', 'IMG/cosmeticos2.png'),
('Natura Ilía, 50ml', 'c', '169.90','Ilía Feminino é uma fragrância que exalta a força e a delicadeza da mulher. combinando notas florais e amadeiradas, esta fragrância traduz a essência de uma feminilidade autêntica e elegante.', 'IMG/cosmeticos3.png'),
('Natura Desodorante Roll-On Erva Doce','c','Natura Desodorante Antitranspirante Roll-on Erva Doce te proporciona proteção contra o suor e o mau odor por 48 horas, deixando sua pele com uma sensação de frescor e bem-estar. sua fórmula suave e delicada, enriquecida com o aroma da erva-doce, proporciona uma experiência sensorial agradável, sem irritar a pele.','26.90','IMG/cosmeticos4.png'),
('Natura Óleo Corporal Sève Pimenta Rosa','c','Enriquecido com óleo de amêndoas, Sève Pimenta Rosa deixa a pele macia e hidratada o dia todo além de realçar o seu brilho natural. Sua fragrância sensual e exótica promove a intimidade com o corpo, aflorando beleza e feminilidade.','102.90','IMG/cosmeticos5.png'),
('Natura Essencial Oud Masculino','c','Deo parfum Essencial Oud Masculino é uma fragrância intensa e envolvente que combina o mistério e a riqueza do oud, madeira mais nobre do mundo, com a sensualidade da copaíba, uma madeira da biodiversidade brasileira. o toque exótico de especiarias revela a força e a elegância do homem contemporâneo.','164.90','IMG/cosmeticos6.png'),
('Natura Sabonete em barra corpo e barba Kaiak','c',' Para quem busca praticidade no dia a dia, esse sabonete multiuso é ideal para o barbear e para a limpeza do corpo. Sua fórmula inteligente e multifuncional produz uma espuma cremosa, que facilita o deslizamento da lâmina. Não resseca a pele e mantém a hidratação natural. Para o barbear uso indicado é de até 4 vezes na semana','22.70','IMG/cosmeticos7.png'),
('Natura Base Serúm Nude Me Una','c','24h de duração com efeito Nude Me: natural como uma segunda pele, sem craquelar. Agora com 24 tons! Fórmula tecnológica, que deixa a pele respirar naturalmente com o Complexo Oxygen. Textura ultraleve com cobertura customizável. Com tecnologia de pigmentos, que protege a pele dos danos causados pela luz azul. Para todos os tipos de pele, exceto acneica.','149.90','IMG/cosmeticos8.png'),
('Eudora Combo Siàge Resgate Imediato','c','Ideal para a sua rotina de hair care, o Combo Siàge Resgate Imediato traz itens que vão da limpeza diária ao tratamento semanal, e também finalização, para manter seus fios cada vez mais lindos. Com a exclusiva Biotecnologia Affinité 4D e fórmulas enriquecidas com FIBER Restore®, Siàge Resgate Imediato traz a etapa de reconstrução do cronograma capilar, resgatando imediatamente fios com danos persistentes','139.90','IMG/cosmeticos10.png'),
('Eudora Gel de Limpeza Neo Dermo Purific 150g','c','O Gel de Limpeza Neo Dermo Purific Collection é o item de cuidados para a pele que você já ama e conhece e que vai fazer parte do seu ritual skincare de forma ainda mais eficaz, com ativos biotecnológicos e resultados comprovados. Com uma espuma cremosa, remove imediatamente as impurezas, como a poluição e o excesso de oleosidade da pele, sem ressecar e sem interferir na sua hidratação natural. Além disso, controla a oleosidade para uma pele sequinha ao longo do dia. ','34.99','IMG/cosmeticos11.png'),
('Eudora Gel Esfoliante Corporal La Piel 200g','c','O Gel Esfoliante Corporal La Piel Renovação Celular Cristais do Himalaia age na sua pele com carinho e delicadeza, elevando o seu momento de autocuidado a um nível mais sofisticado e especial.Os cristais do himalaia presentes na fórmula entregam uma esfoliação suave, adequada para a hora do banho.','42.99','IMG/cosmeticos12.png'),
('Eudora Diva Fabulosa Colônia 100ml','c','Inspirado nas festas mais extravagantes do mundo, Eudora Diva Fabulosa Desodorante Colônia te convida a aproveitar a vida ao máximo!
Vestida e perfumada para impressionar e pronta para se divertir, esta fragrância sofisticada é o item da perfumaria feminina que vai te acompanhar nas melhores ocasiões.','129.90','IMG/cosmeticos13.png'),
('O Boticário Egeo Bomb Black Colônia 90ml','c','Com Egeo Bomb Black coisas incríveis podem acontecer. Essa fragrância masculina Fougère Gourmand, jovem e instigante aguça os sentidos e provoca novas sensações. Perfeita para quem gosta de surpreender!
A combinação perfeita entre as notas de Couro que são realçadas com o acorde Sugar Booster Caramel, que traz potência e intensidade para a fragrância através de uma explosão de caramelo, com pitadas de Sal e Baunilha.','119.89','IMG/cosmeticos14.png'),
('O Boticário Combo Presente Glamour Colônia 30ml + Body Spray 100ml ','c','Suas notas florais levemente adocicadas dão um toque envolvente e que atraem olhares pelos lugares onde passam. Charme e imponência não faltam.
E para não te deixar sem esta fragrância única, você pode adquirir o body splash Glamour Desodorante Colônia 75ml e ter este desodorante colônia sempre à sua disposição!','120.80','IMG/cosmeticos15.png'),
('O Boticário Loção Hidratante Corporal Nativa Spa Ameixa Negra 400ml','c','Como símbolo de sensualidade e intensidade, a Loção Hidratante Desodorante Corporal Nativa Spa Ameixa Negra é um estímulo para a pele. É a união de hidratação profunda com um delicioso aroma floral orienta amadeirado.','76.90','IMG/cosmeticos16.png'),
('Natura Ilía, 50ml', 'n','Ilía Feminino é uma fragrância que exalta a força e a delicadeza da mulher. combinando notas florais e amadeiradas, esta fragrância traduz a essência de uma feminilidade autêntica e elegante.', '169.90', 'IMG/cosmeticos3.png');


insert into produto(nome, categoria, descricao, preco, imagem) values
('Colar pingente em gota', 'a', 'Colar dourado longo: Um colar com corrente fina e um pingente alongado em formato de gota ou pêndulo. A peça tem um design minimalista, perfeita para compor looks elegantes e discretos, complementando roupas mais formais.', '59.90', 'IMG/acessorio1.png'),
('Brinco assimétrico', 'a', 'Brinco dourado em forma de elo: Brinco pequeno e delicado, com dois elos entrelaçados. O acabamento polido dá um brilho sutil, tornando-o ideal para o uso diário ou ocasiões mais simples.','59.90', 'IMG/acessorio2.png'),
('Pulseira cravejada', 'a', 'Pulseira estilo tennis em metal dourado com cristais brilhantes, proporcionando um visual elegante e sofisticado. Ideal para ocasiões especiais e para adicionar um toque de brilho a qualquer look.', '159.90', 'IMG/acessorio3.png'),
('Pulseira arco-íris', 'a','Pulseira com contas coloridas: Uma peça divertida e leve, com pequenas contas multicoloridas, que oferece um toque boho e alegre. Ideal para looks de verão ou para adicionar cor ao visual.', '79.90', 'IMG/acessorio4.png'),
('Brinco flor', 'a', 'Brincos pequenos em formato de flor dourada: Brincos com acabamento metálico em forma de flor. A peça combina delicadeza e brilho, adequada para ocasiões casuais e semiformais.', '49.90', 'IMG/acessorio5.png'),
('Brinco argola colorida', 'a', 'Brinco com pedras multicoloridas: Um anel volumoso, composto por diversas pedras em cores vibrantes e detalhes prateados ao redor. O design ousado é ideal para quem gosta de acessórios chamativos.', '39.90', 'IMG/acessorio6.png'),
('Bracelete dourado', 'a', 'Bracelete dourado aberto: Um bracelete minimalista com design simples e moderno. A abertura na parte frontal facilita o uso e oferece um toque casual e elegante, combinando com diferentes estilos.','69.90', 'IMG/acessorio7.png'),
('Colar pingente em gota', 'n', 'Colar dourado longo: Um colar com corrente fina e um pingente alongado em formato de gota ou pêndulo. A peça tem um design minimalista, perfeita para compor looks elegantes e discretos, complementando roupas mais formais.', '59.90', 'IMG/acessorio1.png'),
('Pulseira arco-íris', 'n', 'Pulseira com contas coloridas: Uma peça divertida e leve, com pequenas contas multicoloridas, que oferece um toque boho e alegre. Ideal para looks de verão ou para adicionar cor ao visual.', '79.90', 'IMG/acessorio4.png');


insert into estoque_tamanho(id_produto, quantidade, tamanho) values
('1','3','P'),
('1','3','GG'),
('2','3','P'),
('2','3','M'),
('2','3','G'),
('3','5','P'),
('3','3','GG'),
('4','3','P'),
('5','3','M'),
('6','3','G'),
('7','3','M'),
('8','3','P'),
('9','3','P'),
('10','3','G'),
('11','3','GG'),
('12','3','PP');

insert into estoque_tamanho(id_produto, quantidade, tamanho) values
('13', '4', 'único'),
('14', '4', 'único'),
('15', '4', 'único'),
('16', '4', 'único'),
('17', '4', 'único'),
('18', '4', 'único'),
('19', '4', 'único'),
('20', '4', 'único'),
('21', '4', 'único'),
('22', '4', 'único'),
('23', '4', 'único'),
('24', '4', 'único'),
('25', '4', 'único'),
('26', '4', 'único'),
('27', '4', 'único'),
('28', '4', 'único'),
('29', '4', 'único'),
('30', '4', 'único'),
('31', '4', 'único'),
('32', '4', 'único'),
('33', '4', 'único'),
('34', '4', 'único'),
('35', '4', 'único'),
('36', '4', 'único'),
('37', '4', 'único');


insert into produto(nome, categoria, descricao, preco, imagem) values
('Brinco leque dourado', 'a', 'Par de brincos dourado com design inspirado em leque. O formato semicircular acrescenta um toque moderno e sofisticado','49.90', 'IMG/acessorio8.png'),
('Pulseira pandora','a','Pulseira prata com pingentes diversos azuis. A peça é elegante e detalhada, ideal para complementar looks refinados','35.90', 'IMG/acessorio9.png');
-- ('Brinco Pérola','a','Par de brincos prateado com pedra central em formato de pérola. A moldura tem um acabamento trançado, que adiciona sofitiscação e charme clássico','28.90','IMG/acessorio10.png');

insert into estoque_tamanho(id_produto, quantidade, tamanho) values
('38', '4', 'único'),
('39', '4', 'único'),
('40', '4', 'único');
