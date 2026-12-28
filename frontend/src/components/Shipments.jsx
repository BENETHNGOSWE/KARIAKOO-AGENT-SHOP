const tzs = (n) => (Number(n) || 0).toLocaleString('en-US');

export default function Shipments({ data }) {
  return (
    <section className="panel">
      <h2>Shipment performance</h2>
      <table>
        <thead>
          <tr>
            <th>Batch</th>
            <th>Date</th>
            <th className="num">Pairs in</th>
            <th className="num">Investment</th>
            <th className="num">Sold</th>
            <th className="num">Revenue</th>
            <th className="num">Gross profit</th>
            <th className="num">Remaining</th>
            <th className="num">Unsold value</th>
            <th className="num">Margin</th>
          </tr>
        </thead>
        <tbody>
          {data.map((r) => (
            <tr key={r.batch_id}>
              <td>{r.batch_id}<br /><small>{r.name}</small></td>
              <td>{r.date}</td>
              <td className="num">{r.pairs_in}</td>
              <td className="num">{tzs(r.investment)}</td>
              <td className="num">{r.pairs_sold}</td>
              <td className="num">{tzs(r.revenue)}</td>
              <td className="num">{tzs(r.gross_profit)}</td>
              <td className="num">{r.remaining_pairs}</td>
              <td className="num">{tzs(r.unsold_value)}</td>
              <td className="num">
                <span className={`pill ${r.margin_pct >= 0 ? 'good' : 'bad'}`}>{r.margin_pct}%</span>
              </td>
            </tr>
          ))}
          {data.length === 0 && (
            <tr><td colSpan="10" style={{ color: 'var(--muted)' }}>No shipments recorded yet.</td></tr>
          )}
        </tbody>
      </table>
    </section>
  );
}
