# Own Code!!

import matplotlib.pyplot as plt

# Data
x = [1, 2, 3, 4, 5]
y = [10, 20, 15, 30, 25]

# Draw line chart
plt.plot(x, y, marker='o', color='blue') # type: ignore

# Add title and labels
plt.title("Line Chart") # type: ignore
plt.xlabel("X-axis") # type: ignore
plt.ylabel("Y-axis") # type: ignore

# Display chart
plt.show() # type: ignore
