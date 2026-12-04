<?php
// Padrões desta LP (versionado). O que for salvo no painel fica em admin/data/config.php.
$json = <<<'JSON'
{
  "site": {
    "name": "ON Solutions Brasil",
    "url": "https://onsolutionsbrasil.com.br/lp/consultoria-em-tecnologia/",
    "lang": "pt-BR",
    "locale": "pt_BR"
  },
  "seo": {
    "title": "Consultoria em Tecnologia e TI | ON Solutions Brasil",
    "description": "Consultoria em tecnologia para destravar a sua operação: nem sempre a solução é construir algo novo, às vezes é achar o gargalo. Peça orçamento no WhatsApp.",
    "keywords": "consultoria em tecnologia, consultoria de ti, consultoria em sistemas, diagnóstico de ti, transformação digital, consultoria de software, arquitetura de sistemas",
    "author": "ON Solutions Brasil",
    "robots_index": true,
    "robots_follow": true,
    "max_snippet": true,
    "hreflang": true,
    "legal_robots": "noindex,follow",
    "og_title": "Consultoria em Tecnologia e TI | ON Solutions Brasil",
    "og_description": "Consultoria em tecnologia para destravar a sua operação: nem sempre a solução é construir algo novo, às vezes é achar o gargalo. Peça orçamento no WhatsApp.",
    "og_image": "og-image.png",
    "og_image_alt": "Consultoria em tecnologia | ON Solutions Brasil",
    "og_image_wide": true
  },
  "schema": {
    "enabled": true,
    "org_name": "ON Solutions Brasil",
    "org_url": "https://onsolutionsbrasil.com.br/",
    "org_logo": "assets/img/logo-on.png",
    "phone": "+55 11 97224-3329",
    "contact_phone": "+55 11 97224-3329",
    "email": "contato@onsolutionsbrasil.com.br",
    "country": "BR",
    "service_name": "Consultoria em tecnologia",
    "service_type": "Consultoria em tecnologia da informação",
    "area_served": "Brasil",
    "faq": true
  },
  "contact": {
    "wa_number": "5511972243329",
    "wa_display": "(11) 97224-3329",
    "email": "contato@onsolutionsbrasil.com.br",
    "append_origin": true,
    "display_orig": "(11) 97224-3329",
    "email_orig": "contato@onsolutionsbrasil.com.br"
  },
  "smtp": {
    "port": "587",
    "secure": "tls",
    "from_name": "ON Solutions Brasil",
    "from_email": "contato@onsolutionsbrasil.com.br",
    "reply_to": "contato@onsolutionsbrasil.com.br",
    "notify_to": "contato@onsolutionsbrasil.com.br"
  },
  "sitemap": {
    "enabled": true
  },
  "admin": {
    "user": "admin",
    "hash": "$2y$12$ic3UA/dWUU5pRQE9kB2fpOosNGPXW/Ejj76yaXCCizYWN5bTp4or."
  }
}
JSON;
return json_decode($json, true);
