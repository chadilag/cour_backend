import { useState, useEffect } from "react";
import Layout from "../components/Layout";

const cards = [
  {
    id: 1,
    title: "قرارات محكمة النقض",
    count: "51501",
    unit: "قرار",
    icon: "📄",
    path: "/jurisprudence/naqd",
  },
  {
    id: 2,
    title: "قرارات محاكم الاستئناف",
    count: "4524",
    unit: "قرار",
    icon: "📄",
    path: "/jurisprudence/istiinaf",
  },
  {
    id: 3,
    title: "أحكام المحاكم الابتدائية",
    count: "966",
    unit: "حكم",
    icon: "📄",
    path: "/jurisprudence/ibtidaia",
  },
  {
    id: 4,
    title: "البوابة القضائية للمملكة المغربية",
    isVideo: true,
    path: null,
  },
  {
    id: 5,
    title: "قرارات وأحكام مصحوبة بتعاليق",
    count: "36",
    unit: "قرار",
    icon: "📄",
    path: "/jurisprudence/taaliiq",
  },
  {
    id: 6,
    title: "جديد الاجتهاد القضائي",
    icon: "📄",
    path: "/jurisprudence/jadid",
  },
];

const TOTAL = 56991;

export default function JurisprudencePage() {
  const [showModal, setShowModal] = useState(true);
  const [expanded, setExpanded] = useState(false);

  useEffect(() => {
    window.scrollTo(0, 0);
  }, []);

  const shortText = "يكتسي النشر الرقمي للاجتهاد القضائي أهمية بالغة في ضمان الحق في الولوج إلى المعلومة، والإسهام في تحقيق الأمن القضائي وتعزيز ثقة المتقاضين في مرفق العدالة.";
  const fullText = "يكتسي النشر الرقمي للاجتهاد القضائي أهمية بالغة في ضمان الحق في الولوج إلى المعلومة، والإسهام في تحقيق الأمن القضائي وتعزيز ثقة المتقاضين في مرفق العدالة، والإرتقاء بجودة الأحكام القضائية الصادرة عن سائر محاكم المملكة المغربية. تكريسا لمبادئ الشفافية والنزاهة والنجاعة القضائية وحسن التواصل مع المرتفقين ومساعدي القضاء وسائر المهتمين بالشأن القضائي.";

  return (
    <Layout>
      {/* Modal */}
      {showModal && (
        <div className="jur-overlay" onClick={() => setShowModal(false)}>
          <div className="jur-modal" onClick={e => e.stopPropagation()}>
            <div className="jur-modal-header">
              <button className="jur-modal-close" onClick={() => setShowModal(false)}>✕</button>
              <span className="jur-modal-greeting">مرحبا</span>
            </div>
            <div className="jur-modal-body">
              <p className="jur-modal-label">مجموع القرارات والأحكام المنشورة</p>
              <p className="jur-modal-number">{TOTAL.toLocaleString()}</p>
            </div>
          </div>
        </div>
      )}

      {/* Lang bar */}
      <div className="jur-lang-bar">
        <span className="jur-lang">ESPAÑOL</span>
        <span className="jur-lang">ENGLISH</span>
        <span className="jur-lang">FRANÇAIS</span>
        <span className="jur-lang jur-lang-active">عربي</span>
      </div>

      {/* Banner */}
      <div className="jur-banner">
        <div className="jur-banner-overlay">
          <div className="jur-banner-emblem">🇲🇦</div>
          <div className="jur-banner-text">
            <p className="jur-banner-title-ar">المملكة المغربية</p>
            <p className="jur-banner-title-fr">المجلس الأعلى للسلطة القضائية</p>
          </div>
        </div>
      </div>

      {/* Page title */}
      <div className="jur-page-title">
        البوابة القضائية للمملكة المغربية
      </div>

      {/* Description */}
      <div className="jur-description">
        <p className="jur-desc-text">
          {expanded ? fullText : shortText}
        </p>
        <button className="jur-read-more" onClick={() => setExpanded(!expanded)}>
          {expanded ? "إخفاء..." : "إقرأ أكثر..."}
        </button>
      </div>

      {/* Cards grid */}
      <div className="jur-grid">
        {cards.map(card => (
          card.isVideo ? (
            <div key={card.id} className="jur-card jur-card-video">
              <div className="jur-video-thumb">
                <div className="jur-play-btn">▶</div>
              </div>
              <p className="jur-card-title jur-video-label">{card.title}</p>
            </div>
          ) : (
            <div key={card.id} className="jur-card" style={{ cursor: "pointer" }}>
              <div className="jur-card-icon">
                <svg width="48" height="48" viewBox="0 0 48 48" fill="none">
                  <rect x="8" y="4" width="28" height="36" rx="3" stroke="#c9a227" strokeWidth="2" fill="none"/>
                  <rect x="8" y="4" width="28" height="36" rx="3" fill="#fff9ee"/>
                  <line x1="14" y1="14" x2="30" y2="14" stroke="#c9a227" strokeWidth="1.5"/>
                  <line x1="14" y1="20" x2="30" y2="20" stroke="#c9a227" strokeWidth="1.5"/>
                  <line x1="14" y1="26" x2="24" y2="26" stroke="#c9a227" strokeWidth="1.5"/>
                  <circle cx="34" cy="34" r="8" fill="#1a7a7a"/>
                  <text x="34" y="38" textAnchor="middle" fill="white" fontSize="10" fontWeight="bold">✓</text>
                </svg>
              </div>
              <p className="jur-card-title">{card.title}</p>
              {card.count && (
                <p className="jur-card-count">{card.count} {card.unit}</p>
              )}
            </div>
          )
        ))}
      </div>

    </Layout>
  );
}
