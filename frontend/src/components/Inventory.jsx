const tzs = (n) => (Number(n) || 0).toLocaleString('en-US');

export default function Inventory({ data }) {
  return (
    <section className="panel">
      <h2>Inventory by shipment batch</h2>
      <table>
        <thead>
          <tr>
            <th>Batch</th>
            <th>Shoe type</th>
            <th className="num">Received</th>
            <th className="num">Sold</th>
            <th className="num">Remaining</th>
            <th className="num">Landed cost / pair</th>
            <th className="num">Value remaining</th>
          </tr>
        </thead>
        <tbody>
          {data.map((r) => (
            <tr key={`${r.batch_id}-${r.sku}`}>
              <td>{r.batch_id}<br /><small>{r.batch_name}</small></td>
              <td>{r.label}</td>
              <td className="num">{r.received}</td>
              <td className="num">{r.sold}</td>
              <td className="num">{r.remaining}</td>
              <td className="num">{tzs(r.landed_unit_cost)}</td>
              <td className="num">{tzs(r.value)} TZS</td>
            </tr>
          ))}
          {data.length === 0 && (
            <tr><td colSpan="7" style={{ color: 'var(--muted)' }}>No inventory yet.</td></tr>
          )}
        </tbody>
      </table>
    </section>
  );
}
