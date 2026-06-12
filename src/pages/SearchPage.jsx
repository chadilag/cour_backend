import { useState } from "react";
import Layout from "../components/Layout";

const gharfas = [
  { value: "", label: "الغرفة - رمزها" },
  { value: "MDN", label: "المدنية" },
  { value: "APM", label: "الأحوال الشخصية و الميراث" },
  { value: "AQR", label: "العقارية" },
  { value: "TJR", label: "التجارية" },
  { value: "IDR", label: "الإدارية" },
  { value: "IJT", label: "الاجتماعية" },
  { value: "JNN", label: "الجنائية" },
];

const heyat = [
  { value: "", label: "رمز الهيئة" },
  ...Array.from({ length: 13 }, (_, i) => ({
    value: String(i + 1),
    label: String(i + 1),
  })),
];

const years = [
  { value: "", label: "سنة التسجيل" },
  ...Array.from({ length: 17 }, (_, i) => {
    const y = 2026 - i;
    return { value: String(y), label: String(y) };
  }),
];

const TABS = [
  { id: "details",    label: "تفاصيل الملف" },
  { id: "procedures", label: "الاجراءات" },
  { id: "notes",      label: "المذكرات" },
  { id: "sessions",   label: "الجلسات" },
  { id: "decision",   label: "تجهيز القرار" },
  { id: "referral",   label: "الاحالة" },
];

const DETAIL_ROWS = [
  ["المضمون المحكمة المصدرة للحكم",        "رقم الارسال المحكمة المصدرة للحكم و تاريخه"],
  ["تاريخ تعيين المستشار المقرر",           "بيانات تغيير الهيئة"],
  ["المنطوق",                               "تاريخ توصل الهيئة بالملف"],
  ["تاريخ جاهزية القرار",                   "تاريخ توقيع رئيس الهيئة للقرار"],
  ["",                                      "تاريخ الارسال لتسليم النسخ"],
  ["المحكمة المحال عليها",                  "تاريخ الاحالة على النيابة العامة الملفات الجنائية"],
  ["رقم الارسال",                           "تاريخ الارسال إلى محكمة الموضوع"],
  ["نوع القضية / التهمة",                   "تاريخ الطعن"],
];

export default function SearchPage() {
  const [form, setForm]       = useState({ fileNum: "", gharfa: "", heyaCode: "", year: "" });
  const [activeTab, setActiveTab] = useState("details");
  const [result, setResult] = useState(null);

  const resetForm = () => setForm({ fileNum: "", gharfa: "", heyaCode: "", year: "" });

const handleSearch = async () => {
  const res = await fetch("http://localhost:8000/api/dossiers/recherche", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({
      numero_dossier: form.fileNum,
      gharfa: form.gharfa,
      code_heyat: form.heyaCode,
      annee: form.year,
    }),
  });
  const data = await res.json();
  setResult(data);
};

  return (
    <Layout>
      <div className="sp-wrapper">

        {/* Info box */}
        <div className="sp-info-box">
          <p className="sp-info-text">
            للبحث عن مآل الملف المرجو ادخال الرقم الترتيبي و اختيار الغرفة وسنة التسجيل
          </p>
          <p className="sp-info-sub">تحديد رمز الهيئة ليس إجباريا</p>
          <a className="sp-info-link">InfoDosCC.aspx</a>
        </div>

        {/* Form */}
        <div className="sp-form-box">
          <div className="sp-form-row">
            <input
              className="sp-input"
              placeholder="رقم الملف"
              value={form.fileNum}
              onChange={e => setForm({ ...form, fileNum: e.target.value })}
            />
            <select className="sp-select" value={form.gharfa}    onChange={e => setForm({ ...form, gharfa: e.target.value })}>
              {gharfas.map(g => <option key={g.value} value={g.value}>{g.label}</option>)}
            </select>
            <select className="sp-select" value={form.heyaCode}  onChange={e => setForm({ ...form, heyaCode: e.target.value })}>
              {heyat.map(h => <option key={h.value} value={h.value}>{h.label}</option>)}
            </select>
            <select className="sp-select" value={form.year}      onChange={e => setForm({ ...form, year: e.target.value })}>
              {years.map(y => <option key={y.value} value={y.value}>{y.label}</option>)}
            </select>
          </div>
          <button className="sp-btn-search" onClick={handleSearch}>البحث</button>
          <button className="sp-btn-new" onClick={resetForm}>جديد</button>
        </div>

        {/* Divider */}
        <div className="sp-divider">//</div>

        {/* File summary table */}
        <div className="sp-info-table">
          <div className="sp-info-row">
            <div className="sp-info-label">المحكمة</div>
            <div className="sp-info-cell"></div>
            <div className="sp-info-label">الملف الاستئنافي</div>
            <div className="sp-info-label">تاريخ توصل<br />كتابة الضبط</div>
            <div className="sp-info-cell"></div>
            <div className="sp-info-label">رقم الملف</div>
          </div>
          <div className="sp-info-row">
            <div className="sp-info-label">محامي المطلوب</div>
            <div className="sp-info-cell"></div>
            <div className="sp-info-label">المطلوب</div>
            <div className="sp-info-cell"></div>
            <div className="sp-info-label">محامي الطالب</div>
            <div className="sp-info-label">الطالب</div>
          </div>
          <div className="sp-info-row">
            <div className="sp-info-label">المنطوق</div>
            <div className="sp-info-cell"></div>
            <div className="sp-info-label">تاريخ الجلسة</div>
            <div className="sp-info-cell"></div>
            <div className="sp-info-label">رقم القرار</div>
            <div className="sp-info-label">تاريخ التخلي</div>
          </div>
        </div>

        {/* Tabs */}
        <div className="sp-tabs">
          {TABS.map(tab => (
            <button
              key={tab.id}
              className={`sp-tab${activeTab === tab.id ? " sp-tab-active" : ""}`}
              onClick={() => setActiveTab(tab.id)}
            >
              {tab.label}
            </button>
          ))}
        </div>

        {/* Tab content */}
        <div className="sp-tab-content">
          {activeTab === "details" ? (
            <div className="sp-details-table">
              <div className="sp-details-header">
                <div className="sp-dh-cell">تفاصيل</div>
                <div className="sp-dh-cell sp-dh-label">المعلومة / الاجراء</div>
                <div className="sp-dh-cell">تفاصيل</div>
                <div className="sp-dh-cell sp-dh-label">المعلومة / الاجراء</div>
              </div>
              {DETAIL_ROWS.map(([l1, l2], i) => (
                <div key={i} className="sp-details-row">
                  <div className="sp-details-cell"><input className="sp-cell-input" readOnly /></div>
                  <div className="sp-details-label">{l1}</div>
                  <div className="sp-details-cell"><input className="sp-cell-input" readOnly /></div>
                  <div className="sp-details-label">{l2}</div>
                </div>
              ))}
            </div>
          ) : (
            <div className="sp-tab-placeholder">
              {TABS.find(t => t.id === activeTab)?.label}
            </div>
          )}
        </div>

      </div>
    </Layout>
  );
}
