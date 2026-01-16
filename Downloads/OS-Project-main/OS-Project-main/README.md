# Round Robin Scheduler (GUI)

This small project is a Round-Robin CPU scheduling simulator with a graphical user interface built using CustomTkinter and Matplotlib.

**Purpose**
- Demonstrates Round-Robin scheduling behavior.
- Allows interactive configuration of processes and time quantum.
- Shows per-process metrics and a Gantt chart visualization.

**Files**
- `main.py`: Main application. Builds the GUI, collects input, runs the scheduling algorithm, and renders results.
- `README.md`: This file — explains what's what and how to run.

**How to run (PowerShell)**
1. Install dependencies (only needed once):
```
pip install customtkinter matplotlib
```
2. Run the app:
```
python "c:\\Users\\asifb\\Downloads\\OS-Project-main\\OS-Project-main\\main.py"
```

**GUI: What's what**
- Left panel (Configuration):
  - `Time Quantum`: The slice length for Round-Robin scheduling.
  - `Number of Processes`: How many process input rows to show (max 10).
  - `Process Details` list: For each process you can set `AT` (Arrival Time) and `BT` (Burst Time). Processes are labeled `P1`, `P2`, ...
  - `Calculate & Visualize`: Runs the scheduler and updates the right panel.
  - `Add Process`: Appends a new process row to the `Process Details` list.
  - `Remove Last`: Removes the last process row.
  - `Help`: Opens a pop-up with these instructions (reads the project's `README.md`).

- Right panel (Results):
  - `Scheduling Metrics`: Shows average Turnaround, Waiting, and Response times plus a table with per-process metrics (Arrival, Burst, Completion, TAT, Wait, Response).
  - Gantt chart area: Visual timeline of process execution slices.

**Algorithm**
- Implemented in `runRoundRobinAlgorithm` inside `main.py`.
- Steps:
  - Sort processes by arrival time.
  - Maintain a ready queue (FIFO) using `collections.deque`.
  - Execute each process for at most `Time Quantum` units, preempting and enqueuing unfinished processes.
  - Record completion, turnaround (TAT), waiting (WT), and response (RT) times.
  - Produce a `ganttLog` used to draw the timeline.

**Round-Robin Overview (brief)**
Round-Robin (RR) is a preemptive CPU scheduling algorithm where each ready process is assigned a fixed time slice (the Time Quantum).
- When a process executes for the duration of the quantum without finishing, it is preempted and moved to the back of the ready queue.
- If the process finishes before the quantum expires, it leaves the queue and its completion time is recorded.
- RR aims for fairness and good responsiveness; however, choosing the quantum is a trade-off: a small quantum increases context switches (overhead), while a large quantum approximates FCFS behavior.

**Help & In-App Instructions**
- The in-app `Help` button displays the content of this `README.md` (including the Round-Robin overview) in a popup window for quick reference.
- Use the inline instructions shown at the top of the configuration panel for quick guidance while entering inputs.

**Troubleshooting**
- If you get `ModuleNotFoundError`, install the missing package(s) with `pip install <package>`.
- If the GUI doesn't appear, verify you're running in a desktop environment (headless servers cannot show Tkinter windows).
- Input validation: Enter integer values for arrival and burst times, and an integer for time quantum.

**Extending**
- Add input validation and GUI error messages instead of printing exceptions.
- Save results to a CSV or export the Gantt chart as an image.
- Add presets (example process sets) for quick testing.
- Added dynamic process features: enable/disable processes, reorder rows (↑/↓), Randomize & Load Preset buttons, and inline validation that disables Calculate when values are invalid.

If you'd like, I can also add a `requirements.txt` and a brief in-app `Help` window. Which would you prefer next?