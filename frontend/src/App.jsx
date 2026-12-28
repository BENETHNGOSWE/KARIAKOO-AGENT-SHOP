import { useEffect, useState } from 'react';
import Dashboard from './components/Dashboard';
import Inventory from './components/Inventory';
import Shipments from './components/Shipments';
import PnL from './components/PnL';
import Admin from './components/Admin';

const TABS = [
  { key: 'dashboard', label: 'Dashboard' },
  { key: 'inventory', label: 'Inventory' },
  { key: 'shipments', label: 'Shipments' },
  { key: 'pnl', label: 'Profit & Loss' },
];

export default function App() {
  const [role, setRole] = useState('client');
  const [token, setToken] = useState('');
  const [input, setInput] = useState('');
  const [report, setReport] = useState(null);
  const [shops, setShops] = useState(null);
  const [error, setError] = useState(null);
  const [loading, setLoading] = useState(false);
  const [tab, setTab] = useState('dashboard');

  const loadClient = async (t) => {
    setLoading(true);
    setError(null);
    try {
      const res = await fetch('/api/report', { headers: { Authorization: `Bearer ${t}` } });
      if (res.status === 401) throw new Error('Invalid client token.');
      if (!res.ok) throw new Error(`API error ${res.status}`);
      setReport(await res.json());
      setToken(t);
      setRole('client');
      localStorage.setItem('portal_token', t);
    } catch (e) {
      setError(e.message);
      setReport(null);
    } finally {
      setLoading(false);
    }
  };

  const loadOwner = async (t) => {
    setLoading(true);
    setError(null);
    try {
      const res = await fetch('/api/admin/shops', { headers: { Authorization: `Bearer ${t}` } });
      if (res.status === 401) throw new Error('Invalid owner token.');
      if (!res.ok) throw new Error(`API error ${res.status}`);
      setShops(await res.json());
      setToken(t);
      setRole('owner');
      localStorage.setItem('owner_token', t);
    } catch (e) {
      setError(e.message);
      setShops(null);
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    const owner = localStorage.getItem('owner_token');
    const client = localStorage.getItem('portal_token');
    if (owner) {
      setRole('owner');
      setInput(owner);
      loadOwner(owner);
    } else if (client) {
      setRole('client');
      setInput(client);
      loadClient(client);
    }
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, []);

  const signOut = () => {
    if (role === 'owner') {
      localStorage.removeItem('owner_token');
      setShops(null);
    } else {
      localStorage.removeItem('portal_token');
      setReport(null);
    }
    setToken('');
    setInput('');
    setError(null);
  };

  if (!token) {
    return (
      <div className="gate">
        <h1>Kariakoo Shoe Shop Portal</h1>
        <p>{role === 'owner' ? 'Owner admin — manage your clients.' : 'Enter your shop API token to view your dashboard.'}</p>
        <div className="role-toggle">
          <button className={role === 'client' ? 'active' : ''} onClick={() => setRole('client')}>Client</button>
          <button className={role === 'owner' ? 'active' : ''} onClick={() => setRole('owner')}>Owner</button>
        </div>
        <form onSubmit={(e) => { e.preventDefault(); role === 'owner' ? loadOwner(input) : loadClient(input); }}>
          <input
            value={input}
            onChange={(e) => setInput(e.target.value)}
            placeholder={role === 'owner' ? 'Owner token' : 'API token'}
            autoFocus
          />
          <button type="submit">{loading ? 'Loading…' : 'Open'}</button>
        </form>
        {error && <div className="error">{error}</div>}
        <p className="hint">
          Demo client token: <code>kariakoo-demo-token-0001</code>
          <br />
          Owner token: <code>owner-kariakoo-0001</code>
        </p>
      </div>
    );
  }

  if (role === 'owner' && shops) {
    return <Admin shops={shops} ownerToken={token} onRefresh={() => loadOwner(token)} onSignOut={signOut} />;
  }

  if (role === 'client' && report) {
    return (
      <div className="app">
        <header>
          <h1>Kariakoo Shoe Shop</h1>
          <button className="signout" onClick={signOut}>Sign out</button>
        </header>
        <nav>
          {TABS.map((t) => (
            <button key={t.key} className={tab === t.key ? 'active' : ''} onClick={() => setTab(t.key)}>
              {t.label}
            </button>
          ))}
        </nav>
        {loading && <div className="loading">Loading…</div>}
        {report && !loading && tab === 'dashboard' && <Dashboard data={report} />}
        {report && !loading && tab === 'inventory' && <Inventory data={report.inventory} />}
        {report && !loading && tab === 'shipments' && <Shipments data={report.shipments} />}
        {report && !loading && tab === 'pnl' && <PnL data={report.pnl_monthly} />}
      </div>
    );
  }

  return <div className="loading">Loading…</div>;
}
