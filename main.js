const { app, BrowserWindow } = require('electron');

let mainWindow;

function createWindow() {
    mainWindow = new BrowserWindow({
        width: 1200,
        height: 800,
        minWidth: 1000,
        minHeight: 700,
        autoHideMenuBar: true,
        webPreferences: {
            nodeIntegration: false,
            contextIsolation: true
        }
    });

    // Buka aplikasi PHP dari XAMPP
    mainWindow.loadURL('http://localhost/KKP_DESIGN/login.php');

    // Debug jika gagal membuka halaman
    mainWindow.webContents.on(
        'did-fail-load',
        (event, errorCode, errorDescription) => {
            console.error('Load Error:', errorCode, errorDescription);
        }
    );

    mainWindow.on('closed', () => {
        mainWindow = null;
    });
}

app.whenReady().then(() => {
    createWindow();

    app.on('activate', () => {
        if (BrowserWindow.getAllWindows().length === 0) {
            createWindow();
        }
    });
});

app.on('window-all-closed', () => {
    if (process.platform !== 'darwin') {
        app.quit();
    }
});