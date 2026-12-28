const tzs = (n) => (Number(n) || 0).toLocaleString('en-US');

export default function PnL({ data }) {
  return (
    <section className="panel">
      <h2>Monthly profit &amp; loss</h2>
      <table>
        <thead>
          <tr>
            <th>Month</th>
            <th className="num">Revenue</th>
            <th className="num">Cost of goods</th>
            <th className="num">Gross profit</th>
            <th className="num">Operating costs</th>
            <th className="num">Net profit</th>
            <th className="num">Pairs sold</th>
            <th className="num">Gross margin</th>
            <th className="num">Net margin</th>
          </tr>
        </thead>
        <tbody>
          {data.map((r) => (
            <tr key={r.month}>
              <td>{r.month}</td>
              <td className="num">{tzs(r.revenue)}</td>
              <td className="num">{tzs(r.cogs)}</td>
              <td className="num">{tzs(r.gross_profit)}</td>
              <td className="num">{tzs(r.opex)}</td>
              <td className="num">{tzs(r.net_profit)}</td>
              <td className="num">{r.pairs_sold}</td>
              <td className="num">{r.gross_margin_pct}%</td>
              <td className="num">{r.net_margin_pct}%</td>
            </tr>
          ))}
          {data.length === 0 && (
            <tr><td colSpan="9" style={{ color: 'var(--muted)' }}>No sales yet.</td></tr>
          )}
        </tbody>
      </table>
    </section>
  );
}
