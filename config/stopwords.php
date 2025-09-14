<?php
// config/stopwords.php

return [

    // Idioma por defecto
    'default_locale' => 'en',

    // Stop-words en Español (50)
    'es' => [
        'puta','puto','pendejo','polla','coño','mierda','joder','cabrón',
        'hijo de puta','gilipollas','cojones','culo','zorra','perra','zoofilia',
        'violación','violencia','drogas','marihuana','heroína','cocaína',
        'sexo','pornografía','porno','masturbación','follar','testículos',
        'vagina','clítoris','pedo','teta','pecho','escort','prostituta',
        'casino','apuestas','terrorismo','nazi','racista','islamofobia',
        'homofobia','transfobia','maricón','marica','boludo','imbécil',
        'jodido','chingar','chingada','mongolo',
    ],

    // Stop-words en Inglés (50)
    'en' => [
        'fuck','fucked','fucking','shit','shitty','asshole','bitch','bitches',
        'bastard','cunt','cock','cocksucker','dick','pussy','piss','tits',
        'vagina','penis','testicles','nipple','orgasm','blowjob','handjob',
        'porn','pornography','casino','betting','gambling','drugs','meth',
        'cocaine','heroin','weed','marijuana','cannabis','extremist','terrorism',
        'terrorist','kill','rape','rapist','nigger','faggot','spic','wetback',
        'tranny','kike','chink','molest','pedophile',
    ],

    // Stop-words en Francés (50)
    'fr' => [
        'pute','putain','connasse','merde','chier','salaud','salope',
        'enculé','foutre','bite','couille','violer','drogue',
        'cannabis','pornographie','porno','masturbation','baiser','branler',
        'chatte','clito','tétons','escort','prostituée','casino','pari','bordel',
        'enfoiré','suçer','pédé','tarlouze','tapette','nazi','raciste','terroriste',
        'drogue','héroïne','cocaïne','tabac','alcool','crime','meurtre','tueur','kidnapper','pipi',
    ],

    // Stop-words en Portugués (50)
    'pt' => [
        'puta','porra','caralho','merda','buceta','safado','safada','otário',
        'otária','babaca','arrombado','foda','foder','piranha','viado','gay',
        'maconheiro','maconha','droga','cocaína','heroína','masturbação','tetas',
        'escroto','escort','prostituta','casino','aposta','jogo','terrorismo',
        'nazi','racista','homofobia','transfobia','imbecil','bucetão','rolo','pepeca',
        'testículos','babaquice','chupeta','xoxota','buchuda','pinto','roludo','vagabundo','canalha','putaí',
    ],

    // Stop-words en Alemán (50)
    'de' => [
        'scheiße','arschloch','schwanz','fotze','muschi','fick','ficken','hurensohn',
        'schlampe','nutte','bordell','drogen','koks','kokain','heroin','kiffer',
        'cannabis','porno','pornographie','masturbation','bumsen','vögeln','wichsen',
        'titten','brüste','penis','vagina','testikel','terrorismus','nazi','rassist',
        'schwuchtel','nigger','vergewaltigung','mord','töten','hexen','hexerei','blut','kotzen',
        'ekel','pervers','krank','sick','casino','wetten','spiel','masturbator','dildo','fuck',
    ],

    // Variantes coloquiales por idioma
    'colloquialisms' => [

        'es_latino' => [
            'culero','mierdita','joto','putísima','verga','chingón','chingadera',
            'pinche','malandro','chapulín','cholo','chamba','lacra','fresa','guero','morra',
        ],

        'es' => [
            'gilipollas','tonto del culo','chupapollas','me cago en todo',
            'la madre que te parió','manda huevos','coño','joder','ostia','puñetas',
        ],

        'en_colloq' => [
            'motherfucker','bullshit','asshat','douchebag','dipshit','cockblock',
            'shitshow','shithead','asswipe','titmouse','jackass','clusterfuck',
        ],

        'fr_colloq' => [
            'nique ta mère','branleur','tarlouze','vaseux','gros con','sac à merde',
            'crétin','pédé','enculade','chieur','chié','foutoir',
        ],

        'pt_colloq' => [
            'caralhão','merdinha','boceta','babaca','tinga','cabaço','xexéu','bucetudo',
            'filho da puta','putaria','vagabundagem','cacetada','porradeiro',
        ],

        'de_colloq' => [
            'fick dich','scheißkerl','arschgeige','hurenkind','fotzenschlucker',
            'drecksau','volldepp','wixer','bordsteinschwalbe','mistschwein',
        ],
    ],

];
