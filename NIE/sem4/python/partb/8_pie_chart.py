# Own Code!!

import matplotlib.pyplot as plt

# Data
subjects = ['Python', 'Java', 'C++', 'C']
marks = [80, 60, 70, 50]

# Draw pie chart
plt.pie(marks, labels=subjects, autopct='%1.1f%%') # type: ignore

# Add title
plt.title("Marks Distribution") # type: ignore

# Display chart
plt.show() # type: ignore