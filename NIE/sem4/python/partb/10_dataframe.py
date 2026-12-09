# Own Code!!
import pandas as pd

# Read Excel file
df = pd.read_excel("students.xlsx") # type: ignore

# Display original DataFrame
print("Original DataFrame:")
print(df)

# Display first 3 rows
print("\nFirst 3 Rows:")
print(df.head(3))

# Filter students with marks greater than 80
print("\nStudents with Marks Greater than 80:")
print(df[df["Marks"] > 80])

# Calculate average marks
print("\nAverage Marks:", df["Marks"].mean())
