#!/usr/bin/env python3
import tkinter as tk
from tkinter import ttk, scrolledtext
import subprocess
import os
import sys
import signal
import threading
import webbrowser
import time

class DashboardControlPanel:
    def __init__(self, root):
        self.root = root
        self.root.title("IoT Plant Dashboard - Control Panel")
        self.root.geometry("750x550")
        self.root.configure(bg="#0f172a") # Slate-900
        
        self.laravel_proc = None
        self.vite_proc = None
        self.is_running = False
        
        self.project_dir = __import__("os").path.dirname(__import__("os").path.abspath(__file__))
        
        # Color Palette
        self.bg_color = "#0f172a"
        self.card_color = "#1e293b" # Slate-800
        self.text_color = "#f8fafc" # Slate-50
        self.primary_color = "#3b82f6" # Blue-500
        self.success_color = "#10b981" # Emerald-500
        self.danger_color = "#ef4444" # Red-500
        self.console_bg = "#020617" # Slate-950
        
        self.setup_ui()
        
        # Safe termination on window close
        self.root.protocol("WM_DELETE_WINDOW", self.on_close)

    def setup_ui(self):
        # Master Style Configurations
        style = ttk.Style()
        style.theme_use('clam')
        style.configure("TFrame", background=self.bg_color)
        
        # Header Label Frame
        header_frame = tk.Frame(self.root, bg=self.bg_color, pady=15)
        header_frame.pack(fill=tk.X)
        
        title_label = tk.Label(header_frame, text="PLANT SENSOR IoT DASHBOARD", font=("Helvetica", 16, "bold"), fg=self.text_color, bg=self.bg_color)
        title_label.pack()
        
        subtitle_label = tk.Label(header_frame, text="Desktop Server Control Panel & Research Assistant Manager", font=("Helvetica", 10), fg="#94a3b8", bg=self.bg_color)
        subtitle_label.pack(pady=2)

        # Control Panel Actions Card
        control_card = tk.Frame(self.root, bg=self.card_color, bd=1, relief=tk.FLAT, padx=20, pady=20)
        control_card.pack(fill=tk.X, padx=25, pady=5)
        
        # Status Block
        status_label_title = tk.Label(control_card, text="SYSTEM STATUS:", font=("Helvetica", 10, "bold"), fg="#94a3b8", bg=self.card_color)
        status_label_title.grid(row=0, column=0, sticky=tk.W)
        
        self.status_val = tk.Label(control_card, text="● STOPPED", font=("Helvetica", 11, "bold"), fg=self.danger_color, bg=self.card_color)
        self.status_val.grid(row=0, column=1, sticky=tk.W, padx=10)
        
        # Buttons Grid
        btn_font = ("Helvetica", 10, "bold")
        
        self.start_btn = tk.Button(control_card, text="🚀 START SERVERS", font=btn_font, bg=self.success_color, fg="white", 
                                   activebackground="#059669", activeforeground="white", relief=tk.FLAT, 
                                   padx=15, pady=8, cursor="hand2", command=self.start_servers)
        self.start_btn.grid(row=1, column=0, pady=15, padx=5, sticky=tk.EW)
        
        self.stop_btn = tk.Button(control_card, text="⏹️ STOP SERVERS", font=btn_font, bg=self.danger_color, fg="white",
                                  activebackground="#dc2626", activeforeground="white", relief=tk.FLAT,
                                  padx=15, pady=8, state=tk.DISABLED, cursor="hand2", command=self.stop_servers)
        self.stop_btn.grid(row=1, column=1, pady=15, padx=5, sticky=tk.EW)
        
        self.browse_btn = tk.Button(control_card, text="🌐 OPEN BROWSER", font=btn_font, bg=self.primary_color, fg="white",
                                    activebackground="#2563eb", activeforeground="white", relief=tk.FLAT,
                                    padx=15, pady=8, cursor="hand2", command=self.open_browser)
        self.browse_btn.grid(row=1, column=2, pady=15, padx=5, sticky=tk.EW)

        # Configure columns inside card
        control_card.columnconfigure(0, weight=1)
        control_card.columnconfigure(1, weight=1)
        control_card.columnconfigure(2, weight=1)

        # Scrolled Text Terminal Log Panel
        log_frame = tk.Frame(self.root, bg=self.bg_color)
        log_frame.pack(fill=tk.BOTH, expand=True, padx=25, pady=15)
        
        log_title = tk.Label(log_frame, text="CONSOLE OUTPUT LOGS:", font=("Helvetica", 9, "bold"), fg="#94a3b8", bg=self.bg_color)
        log_title.pack(anchor=tk.W, pady=2)
        
        self.console = scrolledtext.ScrolledText(log_frame, bg=self.console_bg, fg="#e2e8f0", 
                                                font=("Courier New", 9), insertbackground="white",
                                                bd=0, relief=tk.FLAT)
        self.console.pack(fill=tk.BOTH, expand=True)
        self.console.insert(tk.END, "[System info] Control Panel loaded. Click 'START SERVERS' to begin.\n")
        self.console.configure(state=tk.DISABLED)

    def write_log(self, text):
        self.console.configure(state=tk.NORMAL)
        self.console.insert(tk.END, text)
        self.console.see(tk.END)
        self.console.configure(state=tk.DISABLED)

    def read_stream(self, process, name):
        """ Read process outputs sequentially in a background thread """
        for line in iter(process.stdout.readline, b''):
            decoded_line = line.decode('utf-8', errors='ignore')
            self.write_log(f"[{name}] {decoded_line}")
        process.stdout.close()

    def start_servers(self):
        if self.is_running:
            return
            
        self.write_log("\n[System] Commencing server boot sequences...\n")
        self.status_val.configure(text="● STARTING...", fg="#eab308") # Yellow
        self.start_btn.configure(state=tk.DISABLED)
        self.root.update()

        try:
            # Start Laravel server in a new process group (Unix process isolation)
            self.laravel_proc = subprocess.Popen(
                ["php", "artisan", "serve"],
                cwd=self.project_dir,
                stdout=subprocess.PIPE,
                stderr=subprocess.STDOUT,
                preexec_fn=os.setsid
            )
            
            # Start Vite developer server in a new process group
            self.vite_proc = subprocess.Popen(
                ["npm", "run", "dev"],
                cwd=self.project_dir,
                stdout=subprocess.PIPE,
                stderr=subprocess.STDOUT,
                preexec_fn=os.setsid
            )

            # Boot output stream listeners
            threading.Thread(target=self.read_stream, args=(self.laravel_proc, "Laravel"), daemon=True).start()
            threading.Thread(target=self.read_stream, args=(self.vite_proc, "Vite"), daemon=True).start()

            self.is_running = True
            self.status_val.configure(text="● RUNNING", fg=self.success_color)
            self.stop_btn.configure(state=tk.NORMAL)
            
            # Briefly sleep to allow server bindings and auto-launch browser
            self.root.after(1500, self.open_browser)
            
        except Exception as e:
            self.write_log(f"[System Error] Server boot failed: {str(e)}\n")
            self.stop_servers()

    def stop_servers(self):
        if not self.is_running:
            return

        self.write_log("\n[System] Commencing graceful termination sequence...\n")
        self.status_val.configure(text="● STOPPING...", fg="#eab308")
        self.stop_btn.configure(state=tk.DISABLED)
        self.root.update()

        # Bulletproof Unix PGID process tree termination
        if self.laravel_proc:
            try:
                os.killpg(os.getpgid(self.laravel_proc.pid), signal.SIGTERM)
                self.write_log("[System] Laravel PHP server terminated.\n")
            except Exception as e:
                Log_err = str(e)
            self.laravel_proc = None

        if self.vite_proc:
            try:
                os.killpg(os.getpgid(self.vite_proc.pid), signal.SIGTERM)
                self.write_log("[System] Vite asset server terminated.\n")
            except Exception as e:
                Log_err = str(e)
            self.vite_proc = None

        self.is_running = False
        self.status_val.configure(text="● STOPPED", fg=self.danger_color)
        self.start_btn.configure(state=tk.NORMAL)

    def open_browser(self):
        self.write_log("[System] Launching browser to http://127.0.0.1:8000 ...\n")
        webbrowser.open("http://127.0.0.1:8000")

    def on_close(self):
        if self.is_running:
            self.stop_servers()
        self.root.destroy()
        sys.exit(0)

if __name__ == "__main__":
    root = tk.Tk()
    app = DashboardControlPanel(root)
    root.mainloop()
