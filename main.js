const { app, BrowserWindow, ipcMain, dialog } = require('electron');
const path = require('path');
const fs = require('fs');

let mainWindow;

function createWindow() {
 mainWindow = new BrowserWindow({
  width: 1200,
  height: 800,
  webPreferences: {
    preload: path.join(__dirname, 'preload.js'),
    nodeIntegration: false,
    contextIsolation: true,
    webgl: false,          // disable WebGL
    webSecurity: true,
  },
  backgroundColor: '#ffffff',
});


  mainWindow.loadFile('index.html');
}

// Default save folder
const defaultFolder = path.join(app.getPath('documents'), 'JanAushadhi', 'Invoices');
if (!fs.existsSync(defaultFolder)) fs.mkdirSync(defaultFolder, { recursive: true });

// Handle PDF saving directly from renderer
ipcMain.handle('save-pdf', async (event, fileName = 'invoice.pdf') => {
  try {
    const pdfOptions = {
      landscape: true,
      printBackground: true,
      marginsType: 1, // no margins (safe for A5)
      pageSize: 'A5'
    };

    const pdfData = await mainWindow.webContents.printToPDF(pdfOptions);
    const filePath = path.join(defaultFolder, fileName);
    fs.writeFileSync(filePath, pdfData);

    return filePath; // return path to renderer
  } catch (err) {
    console.error('Error generating PDF:', err);
    return null;
  }
});


app.whenReady().then(createWindow);

app.on('window-all-closed', () => {
  if (process.platform !== 'darwin') app.quit();
});

app.on('activate', () => {
  if (!mainWindow) createWindow();
});
