import { useState } from "react";
import Layout from "../components/Layout";

/* ── Data ── */
const mahkamas = [
  { value: "", label: "اختيار المحكمة" },
  { value: "NQD", label: "محكمة النقض" },
  { value: "IBT", label: "الابتدائية" },
  { value: "IDR", label: "الإدارية" },
  { value: "TJR", label: "التجارية" },
  { value: "ASK", label: "العسكرية" },
  { value: "SLT", label: "السلطة القضائية" },
  { value: "TNF", label: "السلطة التنفيذية" },
  { value: "MJS", label: "المجلس الاعلى" },
];

const cities = [
  { value: "", label: "المدينة" },
  { value: "RBT", label: "الرباط" },
  { value: "SLA", label: "سلا" },
  { value: "CSB", label: "الدار البيضاء" },
];

const years = [
  { value: "", label: "سنة" },
  ...Array.from({ length: 17 }, (_, i) => {
    const y = 2026 - i;
    return { value: String(y), label: String(y) };
  }),
];

const months = [
  { value: "", label: "شهر تقديم الطعن" },
  ...Array.from({ length: 12 }, (_, i) => ({
    value: String(i + 1),
    label: String(i + 1),
  })),
];

const fileTypes = [
  { value: "", label: "نوع الملف" },
  { value: "MDN", label: "ملف مدني" },
  { value: "JNN", label: "ملف جنائي" },
];

const TABS = [
  { id: "details", label: "تفاصيل الملف" },
  { id: "procedures", label: "الاجراءات" },
  { id: "notes", label: "المذكرات" },
  { id: "sessions", label: "الجلسات" },
  { id: "decision", label: "تجهيز القرار" },
  { id: "referral", label: "الاحالة" },
];

const DETAIL_ROWS = [
  {
    right: "المستشار المقرر",
    rightInput: true,
    left: "تاريخ التعيين",
    leftInput: true,
  },
  {
    right: "بيانات تغيير الهيئة",
    rightInput: false,
    left: "تاريخ توصل الهيئة بالملف",
    leftInput: false,
  },
  { right: "تاريخ الطعن", rightInput: false, left: "", leftInput: true },
  { right: "نوع القضية/التهمة", rightInput: false, left: "", leftInput: false },
  {
    right: "رقم الارسال و تاريخه",
    rightInput: false,
    left: "المضمون",
    leftInput: false,
  },
  {
    right: "تاريخ توقيع رئيس القسم",
    rightInput: false,
    left: "المنطوق",
    leftInput: false,
  },
  {
    right: "تاريخ الرقمنة",
    rightInput: true,
    left: "تاريخ الارسال لتسليم النسخ",
    leftInput: true,
  },
  {
    right: "تاريخ الاحالة على النيابة العامة",
    rightInput: false,
    left: "",
    leftInput: true,
  },
  {
    right: "المحكمة المحال عليها",
    rightInput: false,
    left: "المضمون",
    leftInput: false,
  },
];

export default function SearchRefPage() {
  const [form, setForm] = useState({
    mahkama: "",
    city: "",
    num: "",
    code: "",
    year: "",
    month: "",
    yearTaon: "",
    fileType: "",
  });
  const [activeTab, setActiveTab] = useState("details");
  const [result, setResult] = useState(null);

  const reset = () =>
    setForm({
      mahkama: "",
      city: "",
      num: "",
      code: "",
      year: "",
      month: "",
      yearTaon: "",
      fileType: "",
    });

  const set = (key, val) => setForm((f) => ({ ...f, [key]: val }));

  const handleSearch = async () => {
    const res = await fetch("http://localhost:8000/api/dossiers/recherche", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        numero_dossier: form.num,
        gharfa: form.mahkama,
        code_heyat: form.code,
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
            للبحث عن مآل الملف المرجو إختيار المحكمة الأصلية و ادخال الرقم
            الاستئنافي و نوع الملف
          </p>
          <p className="sp-info-sub">
            لتدقيق البحث المرجو تحديد بيانات الطعن ولكن ليست إجبارية
          </p>
        </div>

        {/* Form */}
        <div className="sp-form-box">
          {/* Row 1 */}
          <div className="sp-form-row">
            <select
              className="sp-select sp-select-lg"
              value={form.mahkama}
              onChange={(e) => set("mahkama", e.target.value)}
            >
              {mahkamas.map((m) => (
                <option key={m.value} value={m.value}>
                  {m.label}
                </option>
              ))}
            </select>
            <select
              className="sp-select"
              value={form.city}
              onChange={(e) => set("city", e.target.value)}
            >
              {cities.map((c) => (
                <option key={c.value} value={c.value}>
                  {c.label}
                </option>
              ))}
            </select>
            <input
              className="sp-input"
              placeholder="الرقم"
              value={form.num}
              onChange={(e) => set("num", e.target.value)}
            />
            <input
              className="sp-input sp-input-sm"
              placeholder="الرمز"
              value={form.code}
              onChange={(e) => set("code", e.target.value)}
            />
            <select
              className="sp-select sp-select-sm"
              value={form.year}
              onChange={(e) => set("year", e.target.value)}
            >
              {years.map((y) => (
                <option key={y.value} value={y.value}>
                  {y.label}
                </option>
              ))}
            </select>
          </div>

          {/* Row 2 */}
          <div className="sp-form-row">
            <select
              className="sp-select"
              value={form.month}
              onChange={(e) => set("month", e.target.value)}
            >
              {months.map((m) => (
                <option key={m.value} value={m.value}>
                  {m.label}
                </option>
              ))}
            </select>
            <select
              className="sp-select"
              value={form.yearTaon}
              onChange={(e) => set("yearTaon", e.target.value)}
            >
              {[{ value: "", label: "سنة تقديم الطعن" }, ...years.slice(1)].map(
                (y) => (
                  <option key={y.value} value={y.value}>
                    {y.label}
                  </option>
                ),
              )}
            </select>
            <select
              className="sp-select"
              value={form.fileType}
              onChange={(e) => set("fileType", e.target.value)}
            >
              {fileTypes.map((f) => (
                <option key={f.value} value={f.value}>
                  {f.label}
                </option>
              ))}
            </select>
          </div>

          <button className="sp-btn-search">البحث</button>
          <button className="sp-btn-new" onClick={reset}>
            جديد
          </button>
        </div>

        {/* Divider */}
        <div className="sp-divider">//</div>

        {/* File summary table */}
        <div className="sp-info-table">
          <div className="sp-info-row">
            <div className="sp-info-label">المحكمة</div>
            <div className="sp-info-cell"></div>
            <div className="sp-info-label">الملف الاستئنافي</div>
            <div className="sp-info-cell"></div>
            <div className="sp-info-label">تاريخ التسجيل</div>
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
          {TABS.map((tab) => (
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
              {DETAIL_ROWS.map((row, i) => (
                <div key={i} className="sp-details-row">
                  <div className="sp-details-cell">
                    {row.leftInput && (
                      <input className="sp-cell-input" readOnly />
                    )}
                  </div>
                  <div className="sp-details-label">{row.left}</div>
                  <div className="sp-details-cell">
                    {row.rightInput && (
                      <input className="sp-cell-input" readOnly />
                    )}
                  </div>
                  <div className="sp-details-label">{row.right}</div>
                </div>
              ))}
            </div>
          ) : (
            <div className="sp-tab-placeholder">
              {TABS.find((t) => t.id === activeTab)?.label}
            </div>
          )}
        </div>
      </div>
    </Layout>
  );
}
