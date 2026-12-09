# Own Code!!

import matplotlib.pyplot as plt

# Data
marks = [45, 56, 67, 78, 89, 90, 56, 67, 78, 45,
         34, 56, 78, 89, 90, 67, 45, 56, 78, 90]

# Draw histogram
plt.hist(marks, bins=5, color='blue', edgecolor='black') # type: ignore

# Add title and labels
plt.title("Histogram of Student Marks") # type: ignore
plt.xlabel("Marks") # type: ignore
plt.ylabel("Frequency") # type: ignore

# Display chart
plt.show() # type: ignore