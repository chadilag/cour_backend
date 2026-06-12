import { useNavigate, useLocation } from "react-router-dom";
import "../styles/global.css";

const Footer = () => (
  <footer className="cc-footer">
    <div className="cc-footer-grid">
      <div className="cc-footer-col">
        <div className="cc-footer-title">محكمة النقض</div>
        <span className="cc-footer-link">📁 مآل ملف</span>
        <span className="cc-footer-link">📚 الاجتهادات القضائية</span>
        <span className="cc-footer-link">📖 المكتبة الرقمية</span>
      </div>
      <div className="cc-footer-col">
        <div className="cc-footer-title">خدمات الكترونية</div>
      </div>
      <div className="cc-footer-col">
        <div className="cc-footer-title">تواصل</div>
        <span className="cc-footer-link">✉️ اتصل بنا</span>
        <span className="cc-footer-link">💡 أرسل اقتراحاتك</span>
      </div>
      <div className="cc-footer-col">
        <div className="cc-footer-title">تفاعل</div>
        <span className="cc-footer-link"><span className="cc-social-icon fb">f</span> الفايسبوك</span>
        <span className="cc-footer-link"><span className="cc-social-icon tw">t</span> تويتر</span>
        <span className="cc-footer-link"><span className="cc-social-icon gg">G</span> غوغل بليس</span>
        <span className="cc-footer-link">🔗 RSS</span>
      </div>
      <div className="cc-footer-col">
        <div className="cc-footer-title">مواقع ذات صلة</div>
        {["المجلس","القضائية","رئاسة","وزارة","الأمانة","البرلمان"].map(l => (
          <span key={l} className="cc-footer-link">🔗 {l}</span>
        ))}
      </div>
    </div>
    <div className="cc-footer-bottom">جميع الحقوق محفوظة لمحكمة النقض 2024</div>
  </footer>
);

export default function Layout({ children }) {
  const navigate = useNavigate();
  const location = useLocation();

  const navItems = [
    { label: "البحث برقم محكمة النقض", path: "/search" },
    { label: "البحث بمراجع الملف الأصلي", path: "/search-ref" },
    { label: "جداول الجلسات", path: "/sessions" },
  ];

  return (
    <div className="cc-page">

      {/* Top Bar */}
      <div className="cc-topbar">
        <a onClick={() => navigate("/")}>🏠 الموقع الرسمي للمحكمة</a>
        <a>👤 الخدمات القضائية</a>
        <a onClick={() => navigate("/jurisprudence")}>📋 الاجتهادات القضائية</a>
      </div>

      {/* Header */}
      <div className="cc-header">
        <div className="cc-logo-area">
          <span className="cc-logo-ar">محكمة النقض</span>
          <span className="cc-logo-fr">Cour de cassation</span>
        </div>
        <div className="cc-logo-icon">⚖️</div>
      </div>

      {/* Navbar */}
      <nav className="cc-nav">
        {navItems.map((item) => (
          <div
            key={item.path}
            className={`cc-nav-item ${location.pathname === item.path ? "cc-nav-item-active" : ""}`}
            onClick={() => navigate(item.path)}
          >
            {item.label}
            <span className="arrow">▾</span>
          </div>
        ))}
        <div className="cc-nav-home" onClick={() => navigate("/")}>🏠</div>
      </nav>

      {/* Page Content */}
      <main>{children}</main>

      {/* Footer */}
      <Footer />

    </div>
  );
}
