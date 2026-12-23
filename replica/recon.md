# Recon map: expersysone.com (our own site, WordPress -> Laravel Blade)

Scope: web. Same content, new design (dark, futuristic, animated), small back office.
Audience: cinema operators and buyers. Core loop: discover a module -> Contact Us.

## Sources
| source | what |
| --- | --- |
| https://expersysone.com/ and sub-pages | text, images, navigation |
| https://expersysone.com/wp-json/wp/v2/pages | page list |

## Screens
| ID | screen | route | key components |
| --- | --- | --- | --- |
| S01 | Home | / | hero, ecosystem tabs with screenshots, why, why choose us, features, partners, contact |
| S02 | About | /about-expersysone | hero, how it works, benefits, closing text |
| S03 | SpotLight TMS | /spotlight-tms | hero, key features, benefits, CTA |
| S04 | Sentinel NOC | /sentinel-noc | hero, features, integration, team, CTA |
| S05 | MediaCore CMS | /mediacore-cms | hero, features, benefits, team, CTA |
| S06 | Power Control PDU | /power-control-pdu | hero, features, savings stats, benefits, team, CTA |
| S07 | Pricing | /pricing | 3 plan cards |
| S08 | Contact | /contact-us | hours, email, address, phone, form, map |
| S09 | Help center | /help-center | 4 products, request form |
| S10 | Help: SpotLight TMS | /help-center/spotlight-tms | 9 module cards |
| S11 | Help article x9 | /help-center/spotlight-tms/{slug} | headings, tables, screenshots |

## Flows
- F01 Visitor discovers a module: S01 -> S03..S06 -> S08 (2 clicks)
- F02 Operator finds help: S09 -> S10 -> S11 (2 clicks)
- F03 Visitor sends a request (type: Sales / Support / Others): S01|S08|S09 -> message saved, visible in admin
- F04 Editor changes content: /admin -> page -> block -> save

## Data model
- Page: slug, title, meta_description, blocks (json), is_published
- HelpArticle: slug, title, summary, body (html), sort
- Setting: key, value (contact info, footer text, logo)
- ContactMessage: type, name, email, message, read_at
- User: admin

## Not cloned
| item | reason |
| --- | --- |
| Blog posts | demo content of the WordPress theme (2018-2019, lorem ipsum) |
| Old pages (help-center-old, landing, about-us__, pricing-plans, app-landing-home) | unused theme / draft pages |
| foton.qodeinteractive.com slider images | theme demo assets, licensed with the theme |
| Theme icon PNGs | replaced by our own SVG icons |
