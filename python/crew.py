from crewai import Agent, Crew, Process, Task
from crewai.project import CrewBase, agent, crew, task


@CrewBase
class ExampleCrew:
    """Example CrewAI crew for demonstration purposes."""

    @agent
    def researcher(self) -> Agent:
        return Agent(
            role="Senior Research Analyst",
            goal="Uncover cutting-edge developments in {topic}",
            backstory=(
                "You're a seasoned researcher with a keen eye for emerging trends. "
                "Known for your ability to find the most relevant information and "
                "present it in a clear, actionable format."
            ),
            verbose=True,
            allow_delegation=False,
        )

    @agent
    def writer(self) -> Agent:
        return Agent(
            role="Content Strategist",
            goal="Craft compelling content on {topic}",
            backstory=(
                "You're a renowned content strategist, known for your insightful "
                "and engaging articles. You transform complex concepts into "
                "compelling narratives."
            ),
            verbose=True,
            allow_delegation=False,
        )

    @task
    def research_task(self) -> Task:
        return Task(
            description=(
                "Conduct a thorough research about {topic}. "
                "Make sure to find the most relevant information and compile "
                "a detailed summary of your findings."
            ),
            expected_output=(
                "A comprehensive research report with key findings, trends, "
                "and actionable insights about {topic}."
            ),
            agent=self.researcher(),
        )

    @task
    def writing_task(self) -> Task:
        return Task(
            description=(
                "Using the research findings, create an engaging article about {topic}. "
                "The article should be informative yet accessible to a general audience."
            ),
            expected_output=(
                "A well-structured article of approximately 500 words about {topic}, "
                "incorporating the research findings."
            ),
            agent=self.writer(),
        )

    @crew
    def crew(self) -> Crew:
        return Crew(
            agents=[self.researcher(), self.writer()],
            tasks=[self.research_task(), self.writing_task()],
            process=Process.sequential,
            verbose=True,
        )

    def run(self, topic: str) -> str:
        """Run the crew with the given topic."""
        result = self.crew().kickoff(inputs={"topic": topic})
        return result.raw
