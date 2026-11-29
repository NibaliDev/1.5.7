export function save(key, data) {
    try { localStorage.setItem(key, JSON.stringify(data)); } catch {}
}

export function load(key, fallback = null) {
    try {
        const raw = localStorage.getItem(key);
        return raw === null ? fallback : JSON.parse(raw);
    } catch {
        return fallback;
    }
}

export function remove(key) {
    try { localStorage.removeItem(key); } catch {console.log("Lyckades inte rensa localStorage.")}
}