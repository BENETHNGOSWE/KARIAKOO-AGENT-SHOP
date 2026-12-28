import { useState } from 'react';

const tzs = (n) => (Number(n) || 0).toLocaleString('en-US');

export default function Admin({ shops, ownerToken, onRefresh, onSignOut }) {
  const [name, setName] = useState('');
  const [busy, setBusy] = useState(false);
  const [msg, setMsg] = useState(null);
  const [created, setCreated] = useState(null);

  const auth = { Authorization: `Bearer ${ownerToken}` };

  const create = async (e) => {
    e.preventDefault();
    setBusy(true);
    setMsg(null);
    setCreated(null);
    try {
      const res = await fetch('/api/admin/shops', {
        method: 'POST',
        headers: { ...auth, 'Content-Type': 'application/json' },
        body: JSON.stringify({ name }),
      });
      if (!res.ok) throw new Error(`API ${res.status}`);
      const shop = await res.json();
      setCreated(shop);
      setName('');
      onRefresh();
    } catch (err) {
      setMsg({ type: 'error', text: err.message });
    } finally {
      setBusy(false);
    }
  };

  const resetToken = async (shop) => {
    const res = await fetch(`/api/admin/shops/${shop.id}/reset-token`, { method: 'POST', headers: auth });
    if (res.ok) {
      const updated = await res.json();
      setCreated(updated);
      onRefresh();
    } else {
      setMsg({ type: 'error', text: 'Reset failed.' });
    }
  };

  const remove = async (shop) => {
    if (!window.confirm(`Delete "${shop.name}" and ALL its data? This cannot be undone.`)) return;
    const res = await fetch(`/api/admin/shops/${shop.id}`, { method: 'DELETE', headers: auth });
    if (res.ok) onRefresh();
    else setMsg({ type: 'error', text: 'Delete failed.' });
  };

  const copy = (t) => {
    navigator.clipboard?.writeText(t);
    setMsg({ type: 'ok', text: 'Token copied to clipboard.' });
  };

  return (
    <div className="app">
      <header>
        <h1>Owner Admin</h1>
        <button className="signout" onClick={onSignOut}>Sign out</button>
      </header>

      {created && (
        <div className="created-box">
          <strong>{created.name} created.</strong> Share this token with the client and paste it into
          their n8n <em>Portal Config</em>:
          <div className="token-line">
            <code>{created.api_token}</code>
            <button onClick={() => copy(created.api_token)}>Copy</button>
          </div>
        </div>
      )}

      {msg && <div className={msg.type === 'error' ? 'error' : 'created-box'} style={{ marginBottom: 16 }}>{msg.text}</div>}

      <section className="panel">
        <h2>Create client</h2>
        <form className="create-form" onSubmit={create}>
          <input
            value={name}
            onChange={(e) => setName(e.target.value)}
            placeholder="Client name (e.g. Ali Shoe Store)"
            autoFocus
          />
          <button type="submit" disabled={busy || !name.trim()}>{busy ? 'Creating…' : 'Create client'}</button>
        </form>
      </section>

      <section className="panel">
        <h2>Clients ({shops.length})</h2>
        <table>
          <thead>
            <tr>
              <th>Name</th>
              <th className="num">Revenue</th>
              <th className="num">Sales</th>
              <th className="num">Shipments</th>
              <th className="num">Expenses</th>
              <th>API token</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            {shops.map((s) => (
              <tr key={s.id}>
                <td>{s.name}</td>
                <td className="num">{tzs(s.revenue)} TZS</td>
                <td className="num">{s.sales_count}</td>
                <td className="num">{s.purchases_count}</td>
                <td className="num">{s.expenses_count}</td>
                <td>
                  <code className="tok">{String(s.api_token).slice(0, 14)}…</code>{' '}
                  <button onClick={() => copy(s.api_token)}>Copy</button>
                </td>
                <td>
                  <button onClick={() => resetToken(s)}>Reset token</button>{' '}
                  <button className="danger" onClick={() => remove(s)}>Delete</button>
                </td>
              </tr>
            ))}
            {shops.length === 0 && (
              <tr><td colSpan="7" style={{ color: 'var(--muted)' }}>No clients yet — create one above.</td></tr>
            )}
          </tbody>
        </table>
      </section>
    </div>
  );
}
