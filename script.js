const camps = [
  { id: 1, region: "Омская область", name: "кемпинг «Дача Поддубного»", address: "г. Омск, ул. Пушкина д.1", total: 4, busy: [2] },
  { id: 2, region: "Красноярский край", name: "кемпинг «Лесная поляна»", address: "Ачинский район, с. Ключи, Пионерская долина, 5", total: 8, busy: [1, 4, 5] },
  { id: 3, region: "Алтайский край", name: "кемпинг «Бочки Диогена»", address: "Алтайский район, с. Алтайское, Фадеев лог", total: 10, busy: [2, 3, 7, 9] },
  { id: 4, region: "Алтайский край", name: "кемпинг «Белая дача»", address: "Алтайский район, с. Завьялово, оз. Соленое", total: 6, busy: [3] }
];

function getParams() {
  const p = new URLSearchParams(location.search);
  const today = new Date().toISOString().slice(0, 10);
  const tomorrow = new Date(Date.now() + 86400000).toISOString().slice(0, 10);
  return {
    region: p.get("region") || "",
    checkin: p.get("checkin") || today,
    checkout: p.get("checkout") || tomorrow,
    people: p.get("people") || "1",
    camp: p.get("camp") || "1"
  };
}
