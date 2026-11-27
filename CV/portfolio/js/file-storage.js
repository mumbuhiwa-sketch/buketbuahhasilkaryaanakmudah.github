(function () {
  'use strict';
  const open = () => new Promise((resolve, reject) => {
    const request = indexedDB.open('portfolioFiles', 1);
    request.onupgradeneeded = () => request.result.createObjectStore('files');
    request.onsuccess = () => resolve(request.result);
    request.onerror = () => reject(request.error);
  });
  window.portfolioFileStorage = {
    put(file) { return open().then(db => new Promise((resolve, reject) => { const id = `${Date.now()}-${Math.random().toString(36).slice(2)}`; const r = db.transaction('files', 'readwrite').objectStore('files').put(file, id); r.onsuccess = () => resolve(id); r.onerror = () => reject(r.error); })); },
    get(id) { if (!id) return Promise.resolve(null); return open().then(db => new Promise((resolve, reject) => { const r = db.transaction('files').objectStore('files').get(id); r.onsuccess = () => resolve(r.result || null); r.onerror = () => reject(r.error); })); },
    getUrl(id) { return this.get(id).then(file => file ? URL.createObjectURL(file) : ''); },
    getDataUrl(id) { return this.get(id).then(file => new Promise((resolve, reject) => { if (!file) return resolve(''); const reader = new FileReader(); reader.onload = () => resolve(reader.result); reader.onerror = reject; reader.readAsDataURL(file); })); }
  };
}());
