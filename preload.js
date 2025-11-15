const { contextBridge, ipcRenderer } = require('electron');

contextBridge.exposeInMainWorld('electronAPI', {
  savePDF: (fileName) => ipcRenderer.invoke('save-pdf', fileName)
});
