document.addEventListener("DOMContentLoaded", async () => {
  const section = document.querySelector("[data-testimonials-carousel]");
  const track = section?.querySelector("[data-testimonials-track]");
  if (!section || !track) return;
  const score = document.querySelector(".testimonials-rating-score");
  const count = document.querySelector(".testimonials-rating-count");
  const esc = (value) => String(value ?? "").replace(/[&<>"']/g, c => ({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));
  try {
    const response = await fetch("backend/public/api/testimonials.php", {headers:{Accept:"application/json"}});
    const payload = await response.json();
    if (!response.ok) throw new Error("Impossible de charger les avis.");
    const reviews = payload?.data?.testimonials || [];
    track.dataset.reviewCount = String(reviews.length);
    if (!reviews.length) {
      track.innerHTML = '<article class="testimonial-card"><div class="testimonial-stars">★★★★★</div><blockquote>Aucun avis client publié pour le moment. Revenez bientôt découvrir les expériences de nos voyageurs.</blockquote><div class="testimonial-author"><span class="testimonial-avatar" aria-hidden="true">M</span><div><strong>MIARADI-TRAVEL</strong><span>Vos expériences comptent</span></div></div></article>';
      if (score) score.textContent = "—";
      if (count) count.textContent = "Aucun avis publié";
    } else {
      const average = reviews.reduce((sum, item) => sum + Number(item.rating || 0), 0) / reviews.length;
      if (score) score.textContent = average.toFixed(1).replace(".", ",") + "/5";
      if (count) count.textContent = reviews.length + (reviews.length > 1 ? " avis clients" : " avis client");
      track.innerHTML = reviews.map(item => {
        const rating = Math.max(1, Math.min(5, Number(item.rating || 5)));
        const photo = item.photo_url ? '<img src="' + esc(item.photo_url) + '" alt="" style="width:42px;height:42px;object-fit:cover;border-radius:50%">' : '<span class="testimonial-avatar" aria-hidden="true">' + esc(item.author_name.trim().split(/\s+/).slice(0,2).map(v=>v[0]||"").join("").toUpperCase()) + '</span>';
        return '<article class="testimonial-card"><div class="testimonial-stars" aria-label="Note : ' + rating + ' sur 5">' + "★".repeat(rating) + "☆".repeat(5-rating) + '</div><blockquote>' + esc(item.review_text) + '</blockquote><div class="testimonial-author">' + photo + '<div><strong>' + esc(item.author_name) + '</strong><span>' + esc(item.author_role || "Voyageur MIARADI") + '</span></div></div></article>';
      }).join("");
    }
    document.dispatchEvent(new Event("miaradi:testimonials-updated"));
  } catch (error) {
    track.innerHTML = '<article class="testimonial-card"><div class="testimonial-stars">★★★★★</div><blockquote>Les avis clients seront bientôt disponibles.</blockquote><div class="testimonial-author"><span class="testimonial-avatar">M</span><div><strong>MIARADI-TRAVEL</strong><span>Vos expériences comptent</span></div></div></article>';
  }
});
