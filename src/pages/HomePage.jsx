import { useNavigate } from "react-router-dom";
import Layout from "../components/Layout";

const cards = [
  {
    header: "البحث بمراجع ملف محكمة النقض",
    title: "أتوفر على رقم ملف محكمة النقض",
    body: "تمكنك هذه الخدمة من متابعة ملف شريطة توفرك على رقم ملف محكمة النقض",
    footer: "الخدمات القضائية-مآل الملفات",
    path: "/search",
  },
  {
    header: "البحث بمراجع الملف المطعون في قراره",
    title: "لا أتوفر على رقم ملف محكمة النقض",
    body: "في حالة عدم توفرك على رقم ملف محكمة النقض، تمكنك هذه الخدمة من الحصول عليه انطلاقاً من مراجع الملف المطعون في مقرره",
    footer: "الخدمات القضائية-مآل الملفات",
    path: "/search-ref",
  },
  {
    header: "جداول الجلسات",
    title: "جداول الجلسات",
    body: "توفر هذه الخدمة إمكانية الاطلاع على جداول الجلسات لجميع الهيئات القضائية",
    footer: "الخدمات القضائية-جداول الجلسات",
    path: "/sessions",
  },
];

export default function HomePage() {
  const navigate = useNavigate();

  return (
    <Layout>
      <div className="cc-section-title">خدمات محكمة النقض</div>
      <div className="cc-cards-container">
        {cards.map((card) => (
          <div
            key={card.path}
            className="cc-card"
            style={{ cursor: "pointer" }}
            onClick={() => navigate(card.path)}
          >
            <div className="cc-card-header">{card.header}</div>
            <div className="cc-card-body">
              <div className="cc-card-title">{card.title}</div>
              <div className="cc-card-text">{card.body}</div>
            </div>
            <div className="cc-card-footer">{card.footer}</div>
          </div>
        ))}
      </div>
    </Layout>
  );
}
