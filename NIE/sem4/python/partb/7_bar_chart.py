# Own Code!!

import matplotlib.pyplot as plt

# Data
x = ['Python', 'Java', 'C++', 'C']
y = [80, 60, 70, 50]

# Draw bar chart
plt.bar(x, y, color='green') # type: ignore

# Add title and labels
plt.title("Bar Chart") # type: ignore
plt.xlabel("Programming Languages") # type: ignore
plt.ylabel("Marks") # type: ignore

# Display chart
plt.show() # type: ignore