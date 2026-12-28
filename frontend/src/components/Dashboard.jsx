const tzs = (n) => (Number(n) || 0).toLocaleString('en-US');

export default function Dashboard({ data }) {
  const t = data.totals;
  const today = t.today;
  const month = t.month;

  const moneyCards = [
    { label: 'Revenue today', value: today.revenue, cls: 'pos' },
    { label: 'Gross profit today', value: today.gross_profit, cls: today.gross_profit >= 0 ? 'pos' : 'neg' },
    { label: 'Net profit today', value: today.net_profit, cls: today.net_profit >= 0 ? 'pos' : 'neg' },
    { label: `Revenue · ${month.month}`, value: month.revenue, cls: 'pos' },
    { label: `Gross profit · ${month.month}`, value: month.gross_profit, cls: month.gross_profit >= 0 ? 'pos' : 'neg' },
    { label: `Net profit · ${month.month}`, value: month.net_profit, cls: month.net_profit >= 0 ? 'pos' : 'neg' },
  ];

  const stockCards = [
    { label: 'Pairs received', value: `${t.pairs.received}` },
    { label: 'Pairs sold', value: `${t.pairs.sold}` },
    { label: 'Pairs remaining', value: `${t.pairs.remaining}` },
    { label: 'Stock value at cost', value: `${tzs(t.inventory_value)} TZS` },
  ];

  return (
    <div>
      <section className="cards">
        {moneyCards.map((c) => (
          <div className={`card ${c.cls}`} key={c.label}>
            <div className="label">{c.label}</div>
            <div className="value">{tzs(c.value)} TZS</div>
          </div>
        ))}
      </section>

      <section className="cards">
        {stockCards.map((c) => (
          <div className="card" key={c.label}>
            <div className="label">{c.label}</div>
            <div className="value">{c.value}</div>
          </div>
        ))}
      </section>

      {data.low_stock.length > 0 && (
        <div className="warn">
          ⚠️ Low stock: {data.low_stock.map((s) => `${s.label} (${s.remaining} left)`).join(' · ')}
        </div>
      )}

      <section className="panel">
        <h2>Stock by shoe type</h2>
        <table>
          <thead>
            <tr>
              <th>Shoe type</th>
              <th className="num">Received</th>
              <th className="num">Sold</th>
              <th className="num">Remaining</th>
              <th className="num">Value at cost</th>
            </tr>
          </thead>
          <tbody>
            {data.stock.map((s) => (
              <tr key={s.sku}>
                <td>{s.label}</td>
                <td className="num">{s.received}</td>
                <td className="num">{s.sold}</td>
                <td className="num">{s.remaining}</td>
                <td className="num">{tzs(s.value)} TZS</td>
              </tr>
            ))}
          </tbody>
        </table>
      </section>
    </div>
  );
}
