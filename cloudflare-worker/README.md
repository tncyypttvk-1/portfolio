# Cloudflare Workers sürümü

Workers PHP çalıştırmadığı için Laravel uygulamasını buraya olduğu gibi taşıyamadım. Bu klasör aynı portföyün Workers uyumlu sürümü:

- Blade'in ürettiği sayfa, CSS ve JavaScript `src/index.js` içine gömülü; görünüm Laravel sürümüyle aynı.
- `PortfolioController` ve `PortfolioAssistant` sınıflarındaki mantık JavaScript'e çevrildi: `/api/projects`, `/api/ask`, `/api/health`.
- Asistanın "bu site nerede çalışıyor" cevabı, isteği karşılayan Cloudflare veri merkezinin kodunu (`request.cf.colo`) gösteriyor.

Yayınlama: `npx wrangler deploy` (Free plan, `*.workers.dev` adresi, HTTPS otomatik).
