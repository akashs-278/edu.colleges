# Own Code!!

from tkinter import *  # type: ignore

# Create main window
root = Tk()

# Set window title
root.title("My First GUI")

# Set window size
root.geometry("400x300")

# Create a label
label = Label(root, text="Welcome to Python GUI!", font=("Arial", 16))
label.pack(pady=20)

# Create a text box
entry = Entry(root, width=30)
entry.pack(pady=10)

# Function for button click
def display():
    name = entry.get()
    result.config(text="Hello " + name)

# Create a button
button = Button(root, text="Click Me", command=display)
button.pack(pady=10)

# Create result label
result = Label(root, text="", font=("Arial", 12))
result.pack(pady=10)

# Run the application
root.mainloop()
